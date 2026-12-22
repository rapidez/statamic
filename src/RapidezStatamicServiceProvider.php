<?php

namespace Rapidez\Statamic;

use Illuminate\Foundation\Bootstrap\BootProviders;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as RenderedView;
use Rapidez\Core\Facades\Rapidez;
use Rapidez\Statamic\Actions\GenerateSitemapsAction;
use Rapidez\Statamic\Actions\ImportBrands as ImportBrandsAction;
use Rapidez\Statamic\Commands\ImportBrands;
use Rapidez\Statamic\Commands\InstallCommand;
use Rapidez\Statamic\Commands\InvalidateCacheCommand;
use Rapidez\Statamic\Commands\MigrateCmsPages;
use Rapidez\Statamic\Commands\RepairLocalizedFieldsCommand;
use Rapidez\Statamic\Commands\MigrateNavLinks;
use Rapidez\Statamic\Contracts\ImportsBrands;
use Rapidez\Statamic\Extend\Link\BrandLinkType;
use Rapidez\Statamic\Extend\Link\MagentoRunwayLinkType;
use Rapidez\Statamic\Extend\SitesLinkedToMagentoStores;
use Rapidez\Statamic\Forms\JsDrivers\Vue;
use Rapidez\Statamic\Http\Middleware\SetStoreFromSelectedSite;
use Rapidez\Statamic\Http\ViewComposers\ConfigComposer;
use Rapidez\Statamic\Http\ViewComposers\StatamicGlobalDataComposer;
use Rapidez\Statamic\Listeners\ClearNavTreeCache;
use Rapidez\Statamic\Listeners\SetCollectionsForNav;
use Rapidez\Statamic\StaticCaching\CustomInvalidator;
use Rapidez\Statamic\Tags\Alternates;
use Rapidez\Statamic\Widgets\Indexer;
use Statamic\Events\GlobalSetDeleted;
use Statamic\Events\GlobalVariablesSaved;
use Statamic\Events\NavCreated;
use Statamic\Events\NavTreeSaved;
use Statamic\Facades\Blueprint;
use Statamic\Forms\Fieldtypes\Heading;
use Statamic\Facades\Entry;
use Statamic\Facades\Permission;
use Statamic\Facades\Site;
use Statamic\Facades\Site as SiteFacade;
use Statamic\Fieldtypes\Link;
use Statamic\Http\Controllers\FrontendController;
use Statamic\Http\Middleware\RedirectAbsoluteDomains;
use Statamic\Sites\Sites;
use Statamic\Statamic;
use Statamic\StaticCaching\Cacher;
use Statamic\StaticCaching\Middleware\Cache as StaticCache;
use Statamic\View\Cascade as StatamicCascade;
use StatamicRadPack\Runway\ResourceLinkType;
use StatamicRadPack\Runway\Runway;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;
use TorMorten\Eventy\Facades\Eventy;

class RapidezStatamicServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->extend(Sites::class, fn () => new SitesLinkedToMagentoStores());

        $this->app->singleton(RapidezStatamic::class);

        $this->app->bind(ImportsBrands::class, ImportBrandsAction::class);

        // Since we have our own way of exposing the globals to the view,
        // we can overwrite Statamic's functionality so we don't query for the
        // globals multiple times. In our way we cache the globals to increase performance.
        $this->app->extend(StatamicCascade::class, function () {
            return new \Rapidez\Statamic\View\Cascade(app()->request, SiteFacade::current());
        });

        $this->app->booted(function () {
            $router = app(Router::class);
            $router->pushMiddlewareToGroup('web', StaticCache::class);
            $router->pushMiddlewareToGroup('web', RedirectAbsoluteDomains::class);
            $router->pushMiddlewareToGroup('statamic.cp.authenticated', SetStoreFromSelectedSite::class);
        });
        $this->app->afterBootstrapping(BootProviders::class, function () {
            // Prevent infinite locks by removing the static cache from the statamic.web middleware.
            $router = app(Router::class);
            $router->removeMiddlewareFromGroup('statamic.web', StaticCache::class);
        });
    }

    public function boot()
    {
        $this
            ->bootCommands()
            ->bootConfig()
            ->bootDirectives()
            ->bootRoutes()
            ->bootViews()
            ->bootListeners()
            ->bootRunway()
            ->bootComposers()
            ->bootPublishables()
            ->bootBuilder()
            ->bootSitemaps()
            ->bootStaticCaching()
            ->bootTranslations()
            ->bootRunwayLinkTypes()
            ->bootUncacheable()
            ->bootPermissions()
            ->bootWidgets()
            ->bootCpRoutes()
            ->bootVite()
            ->bootDashboardIndexerWidget()
            ->bootFormFieldtypes();

        Vue::register();
        Alternates::register();
    }

    protected function bootTranslations(): self
    {
        $this->loadTranslationsFrom(__DIR__.'/../lang', 'rapidez-statamic');
        $this->loadJsonTranslationsFrom(__DIR__.'/../lang');

        return $this;
    }

    protected function bootBuilder(): self
    {
        config(['statamic.builder' => [
            ...(config('statamic.builder') ?? []),
            ...config('rapidez.statamic.builder'),
        ]]);

        return $this;
    }

    public function bootCommands(): self
    {
        $this->commands([
            ImportBrands::class,
            InstallCommand::class,
            InvalidateCacheCommand::class,
            MigrateCmsPages::class,
            RepairLocalizedFieldsCommand::class,
            MigrateNavLinks::class,
        ]);

        return $this;
    }

    public function bootConfig(): self
    {
        $this->mergeConfigFrom(__DIR__.'/../config/rapidez/statamic.php', 'rapidez.statamic');
        $this->mergeConfigFrom(__DIR__.'/../config/rapidez/statamic/builder.php', 'rapidez.statamic.builder');
        $this->mergeConfigFrom(__DIR__.'/../config/rapidez/statamic/migration.php', 'rapidez.statamic.migration');

        return $this;
    }

    protected function bootDirectives(): static
    {
        Blade::directive('nocacheScoped', function (string $expression): string {
            return '<?php echo app("Statamic\StaticCaching\NoCache\BladeDirective")->handle(' . $expression . '); ?>';
        });

        return $this;
    }

    public function bootRoutes(): self
    {
        if (config('rapidez.statamic.routes') && $this->currentSiteIsEnabled()) {
            Rapidez::addFallbackRoute([FrontendController::class, 'index']);
        }

        return $this;
    }

    public function bootViews(): self
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'rapidez-statamic');

        return $this;
    }

    public function bootListeners(): self
    {
        if ($this->currentSiteIsEnabled()) {
            Event::listen([GlobalVariablesSaved::class, GlobalSetDeleted::class], function () {
                Cache::forget('statamic-globals-'.Site::selected()->handle());
            });

            Event::listen(NavCreated::class, SetCollectionsForNav::class);
            Event::listen(NavTreeSaved::class, ClearNavTreeCache::class);

            Eventy::addFilter('rapidez.statamic.category.entry.data', fn ($category) => [
                'title' => $category->name,
                'slug' => trim($category->url_key),
            ]);

            Eventy::addFilter('rapidez.statamic.product.entry.data', fn ($product) => [
                'title' => $product->name,
                'slug' => trim($product->url_key),
            ]);

            Eventy::addFilter('rapidez.statamic.brand.entry.data', fn ($brand) => [
                'title' => $brand->value_store,
                'slug' => trim($brand->value_admin),
            ]);
        }

        return $this;
    }

    public function bootRunway(): self
    {
        if (config('rapidez.statamic.runway.configure') && $this->currentSiteIsEnabled()) {
            config(['runway.resources' => array_merge(
                config('rapidez.statamic.runway.resources') ?? [],
                config('runway.resources') ?? []
            )]);
        }

        if (! Statamic::isCpRoute() || $this->isRunwayCpRoute()) {
            Blueprint::addNamespace('collections.brands', resource_path('blueprints/vendor/runway'));
            Blueprint::addNamespace('collections.products', resource_path('blueprints/vendor/runway'));
            Blueprint::addNamespace('collections.categories', resource_path('blueprints/vendor/runway'));
        }
        Blueprint::addNamespace('vendor.runway', resource_path('blueprints/vendor/runway'));

        return $this;
    }

    public function bootComposers(): self
    {
        if (config('rapidez.statamic.fetch.product') && $this->currentSiteIsEnabled()) {
            View::composer('rapidez::product.overview', function (RenderedView $view) {
                $entry = Entry::query()
                    ->where('collection', 'products')
                    ->where('site', $this->getSiteHandleByStoreId())
                    ->where('linked_product', config('frontend.product.sku'))
                    ->first();

                $view->with('content', optionalDeep($entry));
            });
        }

        if (config('rapidez.statamic.fetch.category') && $this->currentSiteIsEnabled()) {
            View::composer('rapidez::category.overview', function (RenderedView $view) {
                $entry = Entry::query()
                    ->where('collection', 'categories')
                    ->where('site', $this->getSiteHandleByStoreId())
                    ->where('linked_category', config('frontend.category.entity_id'))
                    ->first();

                $view->with('content', optionalDeep($entry));
            });
        }

        if ($this->currentSiteIsEnabled()) {
            $this->app->singleton(StatamicGlobalDataComposer::class);
            View::composer('*', StatamicGlobalDataComposer::class);
        }

        View::composer('rapidez::layouts.app', ConfigComposer::class);

        return $this;
    }

    public function bootPublishables(): self
    {
        $this->publishes([
            __DIR__.'/../resources/content/assets' => base_path('content/assets'),
            __DIR__.'/../resources/fieldsets' => resource_path('fieldsets'),
            __DIR__.'/../resources/blueprints/runway' => resource_path('blueprints/vendor/runway'),
        ], 'rapidez-statamic-content');

        $this->publishes([
            __DIR__.'/../resources/views' => resource_path('views/vendor/rapidez-statamic'),
        ], 'views');

        $this->publishes([
            __DIR__.'/../config/rapidez/statamic.php' => config_path('rapidez/statamic.php'),
            __DIR__.'/../config/rapidez/statamic/builder.php' => config_path('rapidez/statamic/builder.php'),
            __DIR__.'/../config/rapidez/statamic/migration.php' => config_path('rapidez/statamic/migration.php'),
        ], 'config');

        $this->publishes([
            __DIR__.'/../src/Models/User.php' => app_path('Models/User.php'),
        ], 'rapidez-user-model');

        $this->publishes([
            __DIR__.'/../resources/dist/build' => public_path('vendor/rapidez/statamic/build'),
        ], 'rapidez-statamic-cp');

        return $this;
    }

    public function bootSitemaps(): static
    {
        Eventy::addAction('rapidez.sitemap.generate', fn () => GenerateSitemapsAction::generate(), 20, 1);

        return $this;
    }

    public function bootStaticCaching(): static
    {
        if (! config('statamic.static_caching.invalidation.class')) {
            config()->set(
                'statamic.static_caching.invalidation.class',
                CustomInvalidator::class
            );
        }

        // Statamic only passes the configured rules to the DefaultInvalidator.
        $this->app->bind(CustomInvalidator::class, fn ($app) => new CustomInvalidator(
            $app[Cacher::class],
            $app['config']['statamic.static_caching.invalidation.rules']
        ));

        return $this;
    }

    public function bootUncacheable(): static
    {
        Eventy::addFilter('uncacheable.response', function (SymfonyResponse $response) {
            $response->header('X-Statamic-Uncacheable', 'true');

            return $response;
        });

        return $this;
    }

    public function bootRunwayLinkTypes(): static
    {
        Statamic::booted(function (): void {
            Runway::discoverResources();

            $linkTypes = [
                'product' => MagentoRunwayLinkType::class,
                'category' => MagentoRunwayLinkType::class,
                'brand' => BrandLinkType::class,
            ];

            foreach ($linkTypes as $handle => $linkType) {
                if (Runway::hasResource($handle)) {
                    Link::extend(ResourceLinkType::PREFIX.$handle, $linkType);
                }
            }
        });

        return $this;
    }

    protected function bootPermissions(): self
    {
        Permission::extend(function () {
            Permission::group('rapidez', 'Rapidez', function () {
                Permission::register('run rapidez indexer')
                    ->label(__('rapidez-statamic::messages.permission_run_indexer'));
            });
        });

        return $this;
    }

    protected function bootWidgets(): self
    {
        Indexer::register();

        return $this;
    }

    protected function bootCpRoutes(): self
    {
        Statamic::pushCpRoutes(function () {
            require __DIR__.'/../routes/cp.php';
        });

        return $this;
    }

    protected function bootVite(): self
    {
        $source = realpath(__DIR__.'/../resources/dist/build');
        $target = public_path('vendor/rapidez/statamic/build');

        if ($source && ! file_exists($target)) {
            File::ensureDirectoryExists(dirname($target));
            File::link($source, $target);
        }

        Statamic::vite('rapidez/statamic', [
            'hotFile' => __DIR__.'/../resources/dist/hot',
            'buildDirectory' => 'vendor/rapidez/statamic/build',
            'input' => [
                'resources/js/cp.js',
            ],
        ]);

        return $this;
    }

    protected function bootDashboardIndexerWidget(): self
    {
        if (! config('rapidez.statamic.dashboard_indexer_widget', true)) {
            return $this;
        }

        $widgets = collect(config('statamic.cp.widgets', []));

        $alreadyPresent = $widgets->contains(function (mixed $widget): bool {
            $type = is_string($widget) ? $widget : ($widget['type'] ?? null);

            return $type === 'indexer';
        });

        if ($alreadyPresent) {
            return $this;
        }

        config([
            'statamic.cp.widgets' => $widgets
                ->push([
                    'type' => 'indexer',
                    'width' => 50,
                    'can' => 'run rapidez indexer',
                ])
                ->all(),
        ]);

        return $this;
    }

    public function currentSiteIsEnabled(): bool
    {
        return ! config('statamic.sites.sites.'.Site::current()->handle().'.attributes.disabled', false);
    }

    public function isRunwayCpRoute(): bool
    {
        return request()->is(trim(config('statamic.cp.route'), '/').'/runway/*');
    }

    public function getSiteHandleByStoreId(): string
    {
        $site = Site::all()
            ->filter(fn ($_site) => ($_site?->attributes()['magento_store_id'] ?? null) == config('rapidez.store'))
            ->first();

        return $site?->handle() ?? config('rapidez.store_code');
    }

    protected function bootFormFieldtypes(): self
    {
        // The form builder fieldtypes only exist in newer Statamic 6 releases.
        if (! class_exists(Heading::class)) {
            return $this;
        }

        Heading::appendConfigField('heading_type', [
            'type' => 'select',
            'display' => 'Level',
            'instructions' => 'Choose the level that fits below the title of the page or component.',
            'options' => [
                'h2' => 'H2',
                'h3' => 'H3',
                'h4' => 'H4',
                'strong' => 'Strong',
            ],
            'default' => 'h3',
        ]);

        return $this;
    }
}
