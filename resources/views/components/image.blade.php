@props([
    'image',
    'dimensions' => [['w' => 960]],
    'sizes' => 'auto, 100vw',
    'quality' => 90,
])
@use('Illuminate\Support\Collection')
@use('Rapidez\BladeDirectives\OptionalDeep')
@use('Statamic\Assets\Asset')
@use('Statamic\Fields\Value')
@php
    // Page builder data arrives as OptionalDeep/Value, asset fields without max_files as a collection.
    $asset = $image instanceof OptionalDeep ? $image->get() : $image;
    $asset = $asset instanceof Value ? $asset->value() : $asset;
    $asset = $asset instanceof Collection ? $asset->first() : $asset;

    // Only cropped dimensions use the focal point, so keep it for object-cover on uncropped ones.
    $focus = $asset instanceof Asset ? $asset->get('focus') : null;
    if (is_string($focus) && str_contains($focus, '-') && ! $attributes->has('style')) {
        $attributes = $attributes->merge(['style' => vsprintf('object-position: %d%% %d%%', explode('-', $focus))]);
    }
@endphp
@if ($asset instanceof Asset)
    <x-justbetter::image
        :image="$asset"
        :dimensions="$dimensions"
        :sizes="$sizes"
        :quality="$quality"
        {{ $attributes }}
    />
@endif
