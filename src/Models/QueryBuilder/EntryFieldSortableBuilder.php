<?php

namespace Rapidez\Statamic\Models\QueryBuilder;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\JoinClause;
use StatamicRadPack\Runway\Resource;
use StatamicRadPack\Runway\Runway;

/**
 * Runway sorts listings on the field handle, but fields that only exist on the
 * linked entry are not columns of the Magento table. Those are sorted on the
 * entry data instead. Table columns are read only in the Runway blueprints,
 * so every other blueprint field is an entry field.
 */
class EntryFieldSortableBuilder extends Builder
{
    public function orderBy($column, $direction = 'asc')
    {
        if (! is_string($column) || ! $this->isEntryField($column)) {
            return parent::orderBy($column, $direction);
        }

        $this->joinEntries();
        $direction = strtolower($direction) === 'desc' ? 'desc' : 'asc';

        return $this->orderByRaw("JSON_UNQUOTE(JSON_EXTRACT({$this->entriesTable()}.data, ?)) {$direction}", ['$.'.$column]);
    }

    protected function isEntryField(string $column): bool
    {
        $model = $this->getModel();
        $resource = Runway::allResources()->first(fn (Resource $resource) => $resource->model() instanceof $model);
        $field = $resource?->blueprint()->field($column);

        return $field && $field->visibility() !== 'read_only';
    }

    protected function entriesTable(): string
    {
        return config('statamic.eloquent-driver.table_prefix', 'statamic_').'entries';
    }

    protected function joinEntries(): void
    {
        $query = $this->getQuery();
        $entriesTable = $this->entriesTable();

        if (collect($query->joins ?? [])->contains(fn (JoinClause $join) => $join->table === $entriesTable)) {
            return;
        }

        $model = $this->getModel();

        // Without explicit columns the joined entry columns would overwrite the model attributes.
        if ($query->columns === null) {
            $this->select($model->getTable().'.*');
        }

        $linkColumn = $query->getGrammar()->wrap($model->getTable().'.'.($model->linkKey ?? $model->getKeyName()));

        $this->leftJoin($entriesTable, function (JoinClause $join) use ($model, $entriesTable, $linkColumn) {
            $join->whereRaw("JSON_UNQUOTE(JSON_EXTRACT({$entriesTable}.data, ?)) = {$linkColumn}", ['$.'.$model->linkField])
                ->where($entriesTable.'.collection', '=', $model->collection)
                ->where($entriesTable.'.site', '=', $model->getSiteHandle());
        });
    }
}
