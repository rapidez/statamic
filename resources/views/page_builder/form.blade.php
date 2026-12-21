@php
    $formHandle = $form?->value()?->handle();
@endphp

@if ($formHandle)
    <div class="component form">
        <div class="container">
            <x-rapidez-statamic::form
                :form-handle="$formHandle"
                :submission-text="($submission_text ?? null)?->value()"
                :form-redirect-url="($redirect_url ?? null)?->value()?->url()"
            />
        </div>
    </div>
@endif
