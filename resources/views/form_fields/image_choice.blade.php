@php
    $isMultiple = (bool) ($field['multiple'] ?? false);
    $columns = (int) ($field['columns'] ?? 3);
@endphp
<div @class([
    'grid grid-cols-2 gap-3',
    'sm:grid-cols-3' => $columns === 3,
    'sm:grid-cols-4' => $columns >= 4,
])>
    @foreach ($field['options'] ?? [] as $option)
        <label class="group relative flex cursor-pointer flex-col overflow-hidden rounded-md border-2 border-default bg-white transition-colors hover:border-emphasis has-checked:border-primary has-focus-visible:outline-2 has-focus-visible:outline-offset-2 has-focus-visible:outline-primary">
            <input
                type="{{ $isMultiple ? 'checkbox' : 'radio' }}"
                class="peer sr-only"
                name="{{ $name }}{{ $isMultiple ? '[]' : '' }}"
                value="{{ $option['key'] }}"
                @if ($model) v-model="{{ $model }}" @endif
            >
            @if ($option['image'] ?? false)
                <img src="{{ $option['image'] }}" alt="" class="w-full object-cover" style="aspect-ratio: {{ $field['aspect_ratio'] ?? '4/3' }}" loading="lazy">
            @endif
            <span class="flex items-center justify-between gap-2 px-3 py-2.5 text-sm font-medium text-emphasis">
                {{ $option['label'] ?? $option['key'] }}
                <x-heroicon-o-check class="size-4.5 shrink-0 text-primary opacity-0 transition-opacity peer-checked:opacity-100" aria-hidden="true" />
            </span>
        </label>
    @endforeach
</div>
