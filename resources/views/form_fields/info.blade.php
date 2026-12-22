@use('Statamic\Support\Html')
@php
    $state = $field['state'] ?? 'tip';
@endphp
<div @class([
    'rounded-md border-l-4 px-4 py-3',
    'border-red-600 bg-red-50' => in_array($state, ['danger', 'error']),
    'border-green-600 bg-green-50' => $state === 'success',
    'border-primary bg-white' => ! in_array($state, ['danger', 'error', 'success']),
])>
    <x-rapidez::prose>{!! Html::markdown($field['content'] ?? '') !!}</x-rapidez::prose>
</div>
