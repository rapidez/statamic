<div class="flex flex-col gap-2">
    <div class="flex flex-wrap gap-2">
        @foreach ($field['scale_values'] ?? [] as $value)
            <x-rapidez-statamic::form.chip class="min-w-11 px-3">
                <input type="radio" class="sr-only" name="{{ $name }}" value="{{ $value }}" @if ($model) v-model="{{ $model }}" @endif>
                {{ $value }}
            </x-rapidez-statamic::form.chip>
        @endforeach
    </div>
    @if (($field['low_label'] ?? false) || ($field['high_label'] ?? false))
        <div class="flex justify-between gap-4 text-sm text-muted">
            <span>{{ $field['low_label'] ?? '' }}</span>
            <span class="text-right">{{ $field['high_label'] ?? '' }}</span>
        </div>
    @endif
</div>
