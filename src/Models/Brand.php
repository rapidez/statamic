<?php

namespace Rapidez\Statamic\Models;

use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use StatamicRadPack\Runway\Traits\HasRunwayResource;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute as CastAttribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Rapidez\Core\Facades\Rapidez;
use Rapidez\Statamic\Models\Traits\HasContentEntry;
use Rapidez\Statamic\Observers\RunwayObserver;
use Rapidez\Statamic\Facades\RapidezStatamic;
use Rapidez\Statamic\Models\QueryBuilder\EntryFieldSortableBuilder;

#[ObservedBy([RunwayObserver::class])]
class Brand extends Model
{
    use HasRunwayResource, HasContentEntry;

    protected $table = 'eav_attribute_option';
    protected $primaryKey = 'option_id';
    protected $with = ['entry'];

    public string $linkField = 'linked_brand';
    public string $collection = 'brands';

    protected static function booting()
    {
        static::addGlobalScope(function (Builder $builder) {
            $renamedAdmin = DB::table('eav_attribute_option_value')
                ->select(['value AS value_admin', 'option_id AS sub_option_id', 'store_id']);

            $renamedStore = DB::table('eav_attribute_option_value')
                ->select(['value AS value_store', 'option_id AS sub_option_id', 'store_id']);

            $builder
                ->select('eav_attribute_option.option_id AS option_id')
                ->addSelect('eav_attribute_option.sort_order')
                ->addSelect('value_admin')
                ->selectRaw('IFNULL(value_store, value_admin) AS value_store')
                ->leftJoinSub($renamedAdmin, 'admin_value', function ($join) {
                    $join->on('admin_value.sub_option_id', '=', 'eav_attribute_option.option_id')
                         ->where('admin_value.store_id', 0);
                })
                ->leftJoinSub($renamedStore, 'store_value', function ($join) {
                    $join->on('store_value.sub_option_id', '=', 'eav_attribute_option.option_id')
                         ->where('store_value.store_id', RapidezStatamic::getCurrentStoreId());
                })
                ->where('attribute_id', config('rapidez.statamic.runway.brand_attribute_id'));

            if (! config('rapidez.statamic.runway.show_brands_without_products')) {
                $brandAttributeId = config('rapidez.statamic.runway.brand_attribute_id');
                $storeId = RapidezStatamic::getCurrentStoreId();

                $productIds = Rapidez::withStore($storeId, fn () => Product::query()
                    ->toBase()
                    ->select('catalog_product_entity.entity_id'));

                $builder->whereIn('eav_attribute_option.option_id', fn ($query) => $query
                    ->select('value')
                    ->from('catalog_product_entity_int')
                    ->where('attribute_id', $brandAttributeId)
                    ->whereIn('store_id', [0, $storeId])
                    ->whereIn('entity_id', $productIds));
            }
        });
    }

    protected function url(): CastAttribute
    {
        return CastAttribute::get(fn (): ?string => $this->entry?->url);
    }

    public function scopeRunwaySearch(Builder $query, string $search)
    {
        return $query->where(function (Builder $query) use ($search) {
            $query->where('eav_attribute_option.option_id', 'LIKE', "%{$search}%")
                ->orWhere('value_admin', 'LIKE', "%{$search}%")
                ->orWhere('value_store', 'LIKE', "%{$search}%")
                ->orWhere('sort_order', 'LIKE', "%{$search}%");
        });
    }

    public function newEloquentBuilder($query): Builder
    {
        return new EntryFieldSortableBuilder($query);
    }
}
