{{-- The v-model on this HTML comes from the Vue JS driver. --}}
@if ($field['display'] ?? false)
    <x-rapidez::label>{{ $field['display'] }}</x-rapidez::label>
@endif
{!! $field['field'] !!}
