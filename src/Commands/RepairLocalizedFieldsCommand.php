<?php

namespace Rapidez\Statamic\Commands;

use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Statamic\Entries\Entry as BaseEntry;
use Statamic\Eloquent\Entries\Entry;
use Statamic\Exceptions\BlueprintNotFoundException;

class RepairLocalizedFieldsCommand extends Command
{
    protected $signature = 'rapidez-statamic:repair-localized-fields
        {--collection=* : Collections to repair, defaults to brands, products and categories}
        {--dry-run : Only show what would change}';

    protected $description = 'Recalculate the localized fields of Runway entry localizations saved with the wrong blueprint';

    protected int $repaired = 0;

    protected int $skipped = 0;

    public function handle(): int
    {
        $collections = $this->option('collection') ?: ['brands', 'products', 'categories'];
        $modelClass = app('statamic.eloquent.entries.model');

        if ($this->option('dry-run')) {
            $this->warn('Dry run, nothing will be saved.');
        }

        $modelClass::query()
            ->whereIn('collection', $collections)
            ->whereNotNull('origin_id')
            ->chunkById(100, fn (Collection $models) => $models->each(fn (Model $model) => $this->repair($model)));

        $this->info("Repaired: {$this->repaired}, skipped: {$this->skipped}");

        if ($this->repaired && ! $this->option('dry-run')) {
            $this->comment('Clear the static cache so the pages show the localized content.');
        }

        return self::SUCCESS;
    }

    protected function repair(Model $model): void
    {
        $entry = Entry::fromModel($model);

        if (! $origin = $entry->origin()) {
            $this->warn("Skipped {$this->label($model)}: origin {$model->origin_id} not found");
            $this->skipped++;

            return;
        }

        try {
            $blueprint = $entry->blueprint();
        } catch (BlueprintNotFoundException) {
            $this->warn("Skipped {$this->label($model)}: blueprint not found");
            $this->skipped++;

            return;
        }

        $data = collect($model->data)->except('__localized_fields');
        $current = $model->data['__localized_fields'] ?? null;

        $localized = $blueprint->fields()->localizable()->all()->map->handle()->values()
            ->filter(fn (string $field) => $data->has($field) && $data->get($field) !== $this->originValue($origin, $field))
            // The date isn't stored in the data, keep what the driver decided for it.
            ->when(in_array('date', $current ?? [], true), fn (Collection $fields) => $fields->push('date'))
            ->unique()
            ->values()
            ->all();

        if ($current !== null && collect($current)->sort()->values()->all() === collect($localized)->sort()->values()->all()) {
            return;
        }

        $this->line("{$this->label($model)}: ".($localized ? implode(', ', $localized) : '(none)'));
        $this->repaired++;

        if ($this->option('dry-run')) {
            return;
        }

        $model->timestamps = false;
        $model->data = [...$model->data, '__localized_fields' => $localized];
        $model->saveQuietly();
    }

    // Same lookup as the eloquent driver: the closest origin that carries the field.
    protected function originValue(BaseEntry $origin, string $field): mixed
    {
        while ($origin->hasOrigin() && ! $origin->data()->has($field)) {
            $origin = $origin->origin();
        }

        return $origin->data()->get($field);
    }

    protected function label(Model $model): string
    {
        return "{$model->collection} #{$model->id} ({$model->site})";
    }
}
