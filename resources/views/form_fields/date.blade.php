<x-rapidez::input
    type="date"
    :name="$name"
    :id="$field['id']"
    :required="$isRequired"
    class="aria-invalid:border-red-600"
    :v-model="$model"
    v-bind:aria-invalid="{{ $ariaInvalid }}"
/>
