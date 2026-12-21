@php
    $hasSubmitSlot = isset($submit) && $submit->isNotEmpty();
@endphp

<div class="flex flex-wrap gap-3">
    @if ($isMultiStep)
        <x-rapidez::button.outline type="button" v-if="step > 0" v-on:click="previousStep">
            <x-heroicon-o-arrow-left class="size-4.5 shrink-0" aria-hidden="true" />
            @lang('Previous')
        </x-rapidez::button.outline>

        <x-rapidez::button.primary type="button" v-if="!isLastStep" v-on:click="nextStep">
            @lang('Next')
            <x-heroicon-o-arrow-right class="size-4.5 shrink-0" aria-hidden="true" />
        </x-rapidez::button.primary>
    @endif

    @if ($isMultiStep)
        <template v-if="isLastStep">
    @endif
    @if ($hasSubmitSlot)
        {{ $submit }}
    @else
        <x-rapidez::button.primary type="submit" v-bind:disabled="loading">
            {{ $buttonText ?: __('Send') }}
        </x-rapidez::button.primary>
    @endif
    @if ($isMultiStep)
        </template>
    @endif
</div>
