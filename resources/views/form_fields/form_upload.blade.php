@php
    $isMultiple = ($field['max_files'] ?? null) !== 1;
@endphp
<x-rapidez::input
    type="file"
    :name="$name . ($isMultiple ? '[]' : '')"
    :id="$field['id']"
    :multiple="$isMultiple"
    :required="$isRequired"
    class="h-auto py-2.5 aria-invalid:border-red-600 file:mr-3 file:cursor-pointer file:rounded-md file:border-0 file:bg-emphasis file:px-3 file:py-1.5 file:text-sm file:font-semibold file:text-emphasis"
    v-bind:aria-invalid="{{ $ariaInvalid }}"
/>
