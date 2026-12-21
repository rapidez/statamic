@use('Statamic\Assets\Asset')
@if ($image->value() instanceof Asset)
    <x-justbetter::image
        :image="$image->value()"
        :dimensions="[
            ['w' => 640],
            ['w' => 1280],
        ]"
        sizes="(min-width: 1280px) 1280px, 100vw"
    />
@endif
