<x-rapidez::input
    type="number"
    :step="$field['step'] ?? 1"
    :min="$field['min'] ?? null"
    :max="$field['max'] ?? null"
    :name="$name"
    :id="$field['id']"
    :placeholder="$field['placeholder'] ?? null"
    :required="$isRequired"
    class="aria-invalid:border-red-600"
    :v-model="$model"
    v-bind:aria-invalid="{{ $ariaInvalid }}"
/>
