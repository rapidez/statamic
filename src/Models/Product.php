<?php

namespace Rapidez\Statamic\Models;

use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Rapidez\Statamic\Models\Traits\HasContentEntry;
use Rapidez\Statamic\Observers\RunwayObserver;
use StatamicRadPack\Runway\Traits\HasRunwayResource;

#[ObservedBy([RunwayObserver::class])]
class Product extends EavProduct
{
    use HasRunwayResource, HasContentEntry;

    protected $primaryKey = 'sku';
    protected $keyType = 'string';
    public $incrementing = false;

    public static ?string $modelName = 'runway_product';

    public string $linkField = 'linked_product';
    public string $collection = 'products';

    protected static function booting(): void
    {
        parent::booting();

        static::addGlobalScope(function (Builder $builder) {
            $builder->whereInAttribute('visibility', config('rapidez.statamic.runway.product_visibility'));
        });

        static::addGlobalScope(fn ($builder) => $builder->with('entry'));
    }

    /**
     * Runway's default search only includes columns on the entity table; product names are EAV.
     */
    #[Scope]
    protected function runwaySearch(Builder $query, string $searchQuery): void
    {
        $term = '%'.$searchQuery.'%';
        $table = $query->getModel()->getTable();

        $query->where(function (Builder $q) use ($term, $searchQuery, $table): void {
            $q->whereAttribute('name', 'like', $term)
                ->orWhere($table.'.sku', 'like', $term);

            if (is_numeric($searchQuery)) {
                $q->orWhere($q->getModel()->getQualifiedKeyName(), $searchQuery);
            }
        });
    }
}
