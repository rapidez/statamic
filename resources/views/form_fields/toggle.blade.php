@use('Statamic\Support\Html')
<input type="hidden" name="{{ $name }}" value="0">
<x-rapidez::input.checkbox
    :name="$name"
    :id="$field['id']"
    value="1"
    :required="$isRequired"
    :v-model="$model"
    v-bind:aria-invalid="{{ $ariaInvalid }}"
>
    <span class="[&_a]:underline">
        {!! Html::markdown($field['inline_label'] ?? $field['display'] ?? '') !!}
    </span>
</x-rapidez::input.checkbox>
