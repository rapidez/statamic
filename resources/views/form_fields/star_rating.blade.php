@php
    $maxStars = (int) ($field['max_stars'] ?? 5);
@endphp
{{-- A star is filled when it, or a star after it, is checked or hovered. --}}
<div class="flex w-fit gap-1">
    @for ($star = 1; $star <= $maxStars; $star++)
        <label class="cursor-pointer rounded-sm text-muted transition-colors motion-reduce:transition-none has-focus-visible:outline-2 has-focus-visible:outline-primary [&_svg]:fill-transparent has-checked:text-primary has-checked:[&_svg]:fill-current [&:has(~label_:checked)]:text-primary [&:has(~label_:checked)_svg]:fill-current hover:text-primary hover:[&_svg]:fill-current [&:has(~label:hover)]:text-primary [&:has(~label:hover)_svg]:fill-current">
            <input type="radio" class="sr-only" name="{{ $name }}" value="{{ $star }}" @if ($model) v-model="{{ $model }}" @endif>
            <x-heroicon-o-star class="size-8" aria-hidden="true" />
            <span class="sr-only">{{ trans_choice(':count star|:count stars', $star) }}</span>
        </label>
    @endfor
</div>
