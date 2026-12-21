{{-- No required attribute: the option labels would each get an asterisk, the legend shows it and the server validates. --}}
<div class="flex flex-wrap gap-2">
    @foreach ($field['options'] ?? [] as $value => $label)
        <x-rapidez-statamic::form.chip>
            <input type="radio" class="sr-only" name="{{ $name }}" value="{{ $value }}" @if ($model) v-model="{{ $model }}" @endif>
            {{ __($label ?? $value) }}
        </x-rapidez-statamic::form.chip>
    @endforeach
</div>
