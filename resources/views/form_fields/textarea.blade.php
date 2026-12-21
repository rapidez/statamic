<x-rapidez::input.textarea
    :name="$name"
    :id="$field['id']"
    :placeholder="$field['placeholder'] ?? null"
    :maxlength="$field['character_limit'] ?? null"
    :required="$isRequired"
    class="aria-invalid:border-red-600"
    :v-model="$model"
    v-bind:aria-invalid="{{ $ariaInvalid }}"
/>
