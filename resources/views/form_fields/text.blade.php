@php
    $pattern = collect($field['validate'] ?? [])->first(fn (string $rule): bool => str_starts_with($rule, 'regex:'));
    // Statamic stores the rule as a PHP regex with delimiters, the HTML pattern attribute needs the bare expression.
    $pattern = $pattern ? trim((string) preg_replace('|/[gimsxUu]*$|', '', substr($pattern, 6)), '/') : null;
@endphp
<x-rapidez::input
    :name="$name"
    :id="$field['id']"
    :type="$field['input_type'] ?? 'text'"
    :placeholder="$field['placeholder'] ?? null"
    :autocomplete="$field['autocomplete'] ?? null"
    :maxlength="$field['character_limit'] ?? null"
    :pattern="$pattern"
    :required="$isRequired"
    class="aria-invalid:border-red-600"
    :v-model="$model"
    v-bind:aria-invalid="{{ $ariaInvalid }}"
/>
