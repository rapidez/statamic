@php
    $labels = collect($field['options'] ?? [])->map(fn (?string $label, string $value): string => $label ?? $value);
@endphp
@if ($model)
<ol class="flex flex-col gap-2">
    <li
        v-for="(item, index) in {{ $model }}"
        v-bind:key="item"
        class="flex items-center gap-3 rounded-md border border-emphasis bg-white py-1.5 pl-3.5 pr-1.5 text-sm text-emphasis"
    >
        <input type="hidden" name="{{ $name }}[]" v-bind:value="item">
        <span class="font-semibold text-muted" v-text="index + 1 + '.'"></span>
        <span class="flex-1" v-text="@js($labels)[item]"></span>
        <button
            type="button"
            class="grid size-8 place-items-center rounded-md hover:bg-emphasis disabled:opacity-30"
            v-bind:disabled="index === 0"
            v-bind:aria-label="@js(__('Move up')) + ': ' + @js($labels)[item]"
            v-on:click="{{ $model }}.splice(index - 1, 0, {{ $model }}.splice(index, 1)[0])"
        >
            <x-heroicon-o-chevron-up class="size-4.5" aria-hidden="true" />
        </button>
        <button
            type="button"
            class="grid size-8 place-items-center rounded-md hover:bg-emphasis disabled:opacity-30"
            v-bind:disabled="index === {{ $model }}.length - 1"
            v-bind:aria-label="@js(__('Move down')) + ': ' + @js($labels)[item]"
            v-on:click="{{ $model }}.splice(index + 1, 0, {{ $model }}.splice(index, 1)[0])"
        >
            <x-heroicon-o-chevron-down class="size-4.5" aria-hidden="true" />
        </button>
    </li>
</ol>
@else
    {{-- Inside a group there is no formData to reorder, so the options post in their default order. --}}
    <ol class="flex flex-col gap-2">
        @foreach ($labels as $value => $label)
            <li class="rounded-md border border-emphasis bg-white px-3.5 py-2.5 text-sm text-emphasis">
                <input type="hidden" name="{{ $name }}[]" value="{{ $value }}">
                {{ $loop->iteration }}. {{ $label }}
            </li>
        @endforeach
    </ol>
@endif
