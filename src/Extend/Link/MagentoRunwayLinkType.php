<?php

namespace Rapidez\Statamic\Extend\Link;

use Spatie\Blink\Blink;
use StatamicRadPack\Runway\ResourceLinkType;

/**
 * Runway only registers resources with frontend routing for the Link field.
 * Magento products/categories already have storefront URLs, so we register
 * them ourselves and resolve to Magento paths instead of runway_uris.
 */
class MagentoRunwayLinkType extends ResourceLinkType
{
    public function resolve(string $id, $parent = null, bool $localize = false): mixed
    {
        /** @var Blink $links */
        $links = app('rapidez-statamic.links');

        return $links->once(
            implode('-', [config('rapidez.store'), $this->handle(), $id]),
            function () use ($id, $parent, $localize): ?MagentoModelLink {
                $model = parent::resolve($id, $parent, $localize);

                return $model ? new MagentoModelLink($model) : null;
            }
        );
    }
}
