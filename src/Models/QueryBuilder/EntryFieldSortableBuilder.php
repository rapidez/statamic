<?php

namespace Rapidez\Statamic\Models\QueryBuilder;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Facades\Schema;

class EntryFieldSortableBuilder extends Builder
{
    protected ?array $entryFields = null;

    protected ?array $tableColumns = null;

    public function orderBy($column, $direction = 'asc')
    {
        $model = $this->getModel();

        if (! is_string($column) || ! method_exists($model, 'runwayResource') || ! $model->runwayResource()) {
            return parent::orderBy($column, $direction);
        }

        $this->entryFields ??= $model->runwayResource()->blueprint()->fields()->all()
            ->filter(fn ($field) => $field->visibility() !== 'read_only')
            ->keys()
            ->all();

        $this->tableColumns ??= Schema::getColumnListing($model->getTable());

        // Runway sorts on the column name, but fields that only live in the linked entry are not columns of the Magento table.
        if (! in_array($column, $this->entryFields, true) || in_array($column, $this->tableColumns, true)) {
            return parent::orderBy($column, $direction);
        }

        $entriesTable = $this->joinEntriesTable();
        $direction = strtolower($direction) === 'desc' ? 'desc' : 'asc';

        return $this->orderByRaw("JSON_UNQUOTE(JSON_EXTRACT({$entriesTable}.data, ?)) {$direction}", ['$.'.$column]);
    }

    protected function joinEntriesTable(): string
    {
        $model = $this->getModel();
        $entriesTable = config('statamic.eloquent-driver.table_prefix', 'statamic_').'entries';
        $query = $this->getQuery();

        if (collect($query->joins ?? [])->contains(fn (JoinClause $join) => $join->table === $entriesTable)) {
            return $entriesTable;
        }

        // Without explicit columns the joined entry columns would overwrite the model attributes.
        if ($query->columns === null) {
            $this->select($model->getTable().'.*');
        }

        $grammar = $query->getGrammar();
        $linkColumn = $grammar->wrapTable($model->getTable()).'.'.$grammar->wrap($model->linkKey ?? $model->getKeyName());

        $this->leftJoin($entriesTable, function (JoinClause $join) use ($model, $entriesTable, $linkColumn) {
            $join->whereRaw("JSON_UNQUOTE(JSON_EXTRACT({$entriesTable}.data, ?)) = {$linkColumn}", ['$.'.$model->linkField])
                ->where($entriesTable.'.collection', '=', $model->collection)
                ->where($entriesTable.'.site', '=', $model->getSiteHandle());
        });

        return $entriesTable;
    }
}
