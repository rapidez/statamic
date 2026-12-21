<div class="flex flex-col gap-1 pt-2">
    <x-rapidez::tag :is="$field['heading_type'] ?? 'h3'" class="block text-xl font-semibold tracking-tight text-balance text-emphasis">
        {{ $field['display'] ?? '' }}
    </x-rapidez::tag>
    @if ($field['subheading'] ?? false)
        <p class="text-muted">{{ $field['subheading'] }}</p>
    @endif
</div>
