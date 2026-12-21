{{-- Fields without their own view use the HTML Statamic renders for them; the Vue JS driver adds the v-model. --}}
@if ($field['display'] ?? false)
    <x-rapidez::label>{{ $field['display'] }}</x-rapidez::label>
@endif
{!! $field['field'] !!}
