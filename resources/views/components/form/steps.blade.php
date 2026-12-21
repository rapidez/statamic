@if ($isMultiStep)
    <ol class="flex flex-wrap items-center gap-3">
        @foreach ($sections as $index => $section)
            <li
                class="flex items-center gap-x-3 gap-y-2 font-semibold text-muted"
                v-bind:class="step >= {{ $index }} && 'text-emphasis'"
                v-bind:aria-current="step === {{ $index }} ? 'step' : null"
            >
                @if ($index > 0)
                    <span class="h-0.5 w-8 rounded-full bg-emphasis" aria-hidden="true"></span>
                @endif
                <span class="flex items-center gap-2">
                    <span
                        class="grid size-8 place-items-center rounded-full bg-emphasis"
                        v-bind:class="step >= {{ $index }} && 'bg-primary text-primary-text'"
                        aria-hidden="true"
                    >{{ $index + 1 }}</span>
                    {{ ($section['display'] ?? false) ?: __('Step :step', ['step' => $index + 1]) }}
                </span>
            </li>
        @endforeach
    </ol>
@endif
