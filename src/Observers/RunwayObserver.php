<?php

namespace Rapidez\Statamic\Observers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Statamic\Eloquent\Entries\Entry as StatamicEntry;
use Statamic\Facades\Entry;
use Statamic\StaticCaching\Invalidator;

class RunwayObserver
{
    public function updating(Model $model)
    {
        if (!$model->entry || !$entry = StatamicEntry::fromModel($model->entry)) {
            $entry = Entry::make()
                ->collection($model->collection)
                ->blueprint($model->runwayResource()->handle())
                ->locale($model->getSiteHandle())
                ->data([$model->linkField => $model->{$model->linkKey ?? $model->getKeyName()}]);
        }

        $attributes = $model->getDirty();

        foreach ($attributes as $key => $value) {
            // Is there a way we can detect this earlier?
            // So we know what's coming from for example
            // the blueprint as it's defined there.
            if (is_string($value) && json_validate($value)) {
                $attributes[$key] = json_decode((string) $value, true);
            }
        }

        if ($attributes['slug'] ?? null) {
            $entry->slug($attributes['slug']);
        }

        $entry->merge($attributes);

        // When we save via the facade we can bypass the auto generation
        // of title and slug, we want this because there's no blueprint
        // for the collection. We don't need this for now.
        Entry::save($entry);

        // The entry has no route, the page lives on the url of the model. Runway
        // saves within a transaction, so wait for that before (re)caching.
        DB::afterCommit(fn () => app(Invalidator::class)->refresh($model));

        return false;
    }

    // Just to make sure you can't create or delete
    public function creating(Model $model)
    {
        return false;
    }

    public function deleting(Model $model)
    {
        return false;
    }
}
