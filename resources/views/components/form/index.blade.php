@props([
    'formHandle' => null,
    'buttonText' => null,
    'submissionText' => null,
    'successText' => null,
    'formRedirectUrl' => null,
])
@if ($formHandle)
    @php
        $form = Statamic::tag('form:create')->params(['in' => $formHandle, 'js' => 'vue'])->fetch();
        $sections = $form['sections'];
        $isMultiStep = count($sections) > 1;
        $submissionText = $submissionText ?: $successText;
        $initialData = collect($form['fields'])
            ->mapWithKeys(fn (array $field): array => [
                $field['handle'] => match (true) {
                    $field['type'] === 'ranking' => array_keys($field['options'] ?? []),
                    $field['type'] === 'checkboxes', (bool) ($field['multiple'] ?? false) => (array) ($field['default'] ?? []),
                    default => $field['default'] ?? null,
                },
            ]);
    @endphp

    <form-conditions :initial-data="{{ json_encode($initialData) }}" v-slot="{ formData }">
        <form-submission
            {{ $attributes->twMerge('block scroll-mt-32 bg p-6 md:p-10 lg:p-12') }}
            redirect-url="{{ $formRedirectUrl }}"
            v-slot="{ submit, success, loading, fieldError, generalError, step, isLastStep, nextStep, previousStep }"
            v-cloak
        >
            @include('rapidez-statamic::components.form.success')

            <form v-else class="flex flex-col gap-6" @submit.prevent="submit" @attributes($form['attrs']) novalidate>
                @foreach ($form['params'] as $name => $value)
                    <input type="hidden" name="{{ $name }}" value="{{ $value }}">
                @endforeach

                @if ($form['honeypot'] ?? false)
                    <input name="{{ $form['honeypot'] }}" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">
                @endif

                @include('rapidez-statamic::components.form.steps')

                @foreach ($sections as $index => $section)
                    <div
                        class="grid grid-cols-1 gap-x-8 gap-y-5 sm:grid-cols-12"
                        data-step="{{ $index }}"
                        @if ($isMultiStep) role="group" v-show="step === {{ $index }}" @endif
                    >
                        @if ($section['instructions'] ?? false)
                            <x-rapidez::prose class="sm:col-span-12">{{ $section['instructions'] }}</x-rapidez::prose>
                        @endif

                        @foreach ($section['fields'] as $field)
                            @include('rapidez-statamic::components.form.field')
                        @endforeach
                    </div>
                @endforeach

                @include('rapidez-statamic::components.form.error')
                @include('rapidez-statamic::components.form.actions')
            </form>
        </form-submission>
    </form-conditions>
@endif
