@use('Illuminate\Support\Arr')
@php
    $type = $field['type'];
    $hasOwnView = view()->exists('rapidez-statamic::form_fields.' . $type);
    $isFieldset = in_array($type, ['checkboxes', 'radio', 'yes_no', 'image_choice', 'opinion_scale', 'star_rating', 'ranking', 'group']);
    $isContent = in_array($type, ['info', 'form_heading', 'form_paragraph', 'spacer']);
    $hasOwnLabel = in_array($type, ['toggle', 'turnstile']);
    $wrapper = match (true) {
        $isFieldset => 'fieldset',
        ! $hasOwnView, $isContent, $hasOwnLabel => 'div',
        default => 'label',
    };
    $isRequired = in_array('required', $field['validate'] ?? []);
    // A legend has no input sibling, so the label's own :required asterisk doesn't apply.
    $legendClass = $isRequired ? "after:content-['*']" : null;
    $showLabel = $hasOwnView && ($field['display'] ?? false) && ! $isContent && ! $hasOwnLabel;
    $name = $field['name'] ?? $field['handle'];
    // Fields inside a group post as group[field]; formData has no nested objects to bind them to.
    $model = str_contains($field['handle'], '.') ? null : 'formData.' . $field['handle'];
    $ariaInvalid = "Boolean(fieldError('" . $field['handle'] . "'))";
@endphp

@if (($field['visibility'] ?? null) === 'hidden' || $type === 'hidden')
    <input type="hidden" name="{{ $name }}" value="{{ $field['default'] ?? '' }}">
@else
    <x-rapidez::tag
        :is="$wrapper"
        :v-if="$form['show_field'][$field['handle']] ?? 'true'"
        :class="Arr::toCssClasses([
            'block col-span-1 min-w-0',
            'max-sm:hidden' => $type === 'spacer',
            'sm:col-span-12' => ($field['width'] ?? 100) == 100,
            'sm:col-span-9' => ($field['width'] ?? 100) == 75,
            'sm:col-span-8' => ($field['width'] ?? 100) == 66,
            'sm:col-span-6' => ($field['width'] ?? 100) == 50,
            'sm:col-span-4' => ($field['width'] ?? 100) == 33,
            'sm:col-span-3' => ($field['width'] ?? 100) == 25,
        ])"
    >
        @if ($showLabel)
            @if ($isFieldset)
                <legend><x-rapidez::label :class="$legendClass">{{ $field['display'] }}</x-rapidez::label></legend>
            @else
                <x-rapidez::label>{{ $field['display'] }}</x-rapidez::label>
            @endif
        @endif

        @unless ($isContent && ! $hasOwnView)
            @includeFirst(['rapidez-statamic::form_fields.' . $type, 'rapidez-statamic::form_fields.default'])
        @endunless

        @if ($field['instructions'] ?? false)
            <p class="mt-1.5 text-sm text-muted">{{ $field['instructions'] }}</p>
        @endif

        @unless ($isContent)
            <p
                class="mt-1.5 text-sm text-red-600"
                v-if="fieldError('{{ $field['handle'] }}')"
                v-text="fieldError('{{ $field['handle'] }}')"
            ></p>
        @endunless
    </x-rapidez::tag>
@endif
