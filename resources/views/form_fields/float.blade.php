@php
    $prefix = $field['currency_symbol'] ?? $field['prepend'] ?? null;
@endphp
<div class="relative">
    @if ($prefix)
        <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-sm text-muted" aria-hidden="true">{{ $prefix }}</span>
    @endif
    <x-rapidez::input
        type="number"
        :step="$field['step'] ?? 'any'"
        :min="$field['min'] ?? null"
        :max="$field['max'] ?? null"
        :name="$name"
        :id="$field['id']"
        :placeholder="$field['placeholder'] ?? null"
        :required="$isRequired"
        @class(['aria-invalid:border-red-600', 'pl-8' => $prefix])
        :v-model="$model"
        v-bind:aria-invalid="{{ $ariaInvalid }}"
    />
</div>
