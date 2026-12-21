{{-- justbetter/statamic-turnstile is optional, the field only exists when it is installed. --}}
@if (class_exists(\JustBetter\StatamicTurnstile\View\Components\Widget::class))
    <div data-turnstile-field="{{ $field['handle'] }}">
        <x-turnstile::widget
            :handle="$field['handle']"
            :theme="$field['theme'] ?? null"
            :size="$field['size'] ?? null"
            :appearance="$field['appearance'] ?? null"
        />
    </div>
@endif
