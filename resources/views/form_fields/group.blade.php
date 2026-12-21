<div class="grid grid-cols-1 gap-x-8 gap-y-5 sm:grid-cols-12">
    @foreach ($field['fields'] ?? [] as $groupField)
        @include('rapidez-statamic::components.form.field', ['field' => $groupField])
    @endforeach
</div>
