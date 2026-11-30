<?php

namespace Rapidez\Statamic\Models;

use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Rapidez\Core\Models\Product as CoreProduct;
use Rapidez\Statamic\Models\Traits\HasContentEntry;
use Rapidez\Statamic\Observers\RunwayObserver;
use StatamicRadPack\Runway\Traits\HasRunwayResource;

#[ObservedBy([RunwayObserver::class])]
class Product extends CoreProduct
{
    use HasRunwayResource, HasContentEntry;

    protected $primaryKey = 'entity_id';

    public string $linkField = 'linked_product';
    public string $linkKey = 'sku';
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
