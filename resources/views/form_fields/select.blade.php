@php
    $isMultiple = (bool) ($field['multiple'] ?? false);
@endphp
<x-rapidez::input.select
    :name="$name . ($isMultiple ? '[]' : '')"
    :id="$field['id']"
    :multiple="$isMultiple"
    :required="$isRequired"
    @class(['aria-invalid:border-red-600', 'h-auto min-h-28 py-2 bg-none pr-3.5' => $isMultiple])
    :v-model="$model"
    v-bind:aria-invalid="{{ $ariaInvalid }}"
>
    @unless ($isMultiple)
        <option :value="null" disabled>{{ $field['placeholder'] ?? __('Make a choice') }}</option>
    @endunless
    @foreach ($field['options'] ?? [] as $value => $label)
        <option value="{{ $value }}">{{ $label ?? $value }}</option>
    @endforeach
</x-rapidez::input.select>
