{{-- No required attribute: the option labels would each get an asterisk, the legend shows it and the server validates. --}}
<div @class(['flex gap-x-6 gap-y-2', 'flex-wrap' => $field['inline'] ?? false, 'flex-col' => ! ($field['inline'] ?? false)])>
    @foreach ($field['options'] ?? [] as $value => $label)
        <x-rapidez::input.radio
            :name="$name"
            :value="$value"
            :v-model="$model"
            v-bind:aria-invalid="{{ $ariaInvalid }}"
        >
            {{ $label ?? $value }}
        </x-rapidez::input.radio>
    @endforeach
</div>
