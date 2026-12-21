{{-- No required attribute: the browser would then require every checkbox, the server validates the group. --}}
<div @class(['flex gap-x-6 gap-y-2', 'flex-wrap' => $field['inline'] ?? false, 'flex-col' => ! ($field['inline'] ?? false)])>
    @foreach ($field['options'] ?? [] as $value => $label)
        <x-rapidez::input.checkbox
            :name="$name . '[]'"
            :value="$value"
            :v-model="$model"
            v-bind:aria-invalid="{{ $ariaInvalid }}"
        >
            {{ $label ?? $value }}
        </x-rapidez::input.checkbox>
    @endforeach
</div>
