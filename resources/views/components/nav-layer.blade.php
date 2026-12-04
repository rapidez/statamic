{{--
This is a mobile navigation slideover component for handling multi-level navigations. It makes use of recursion to handle multiple levels of navigation dynamically.
Every layer is a dialog, open the main navigation with:
```blade
<button commandfor="navigation" command="show-modal" class="lg:hidden">Menu</button>
```

## Properties
- `id`           Unique identifier for the current navigation layer.
- `children`     Navigation children data
- `title`        Title displayed in the header. Defaults to "Menu".
- `hasParent`    Indicates if the current menu is a child of another menu. Defaults to false.
- `parentUrl`    URL used for navigating to the parent item when in a nested menu. Displayed with a "Go to" link.
--}}
@props(['id', 'children', 'title' => __('Menu'), 'hasParent' => false, 'parentUrl' => ''])

<x-rapidez::slideover
    :$id
    closedby="any"
    :class="$hasParent ? 'backdrop:hidden' : ''"
>
    <x-rapidez::slideover.header>
        @if ($hasParent)
            <x-rapidez::slideover.back
                class="absolute left-5 top-1/2 -translate-y-1/2"
                :commandfor="$id"
                command="close"
                :aria-label="__('Back')"
            />
        @else
            <div class="absolute left-5 top-1/2 -translate-y-1/2">
                @include('rapidez-statamic::navigation.header-button')
            </div>
        @endif
        <span class="max-w-full truncate px-10 font-semibold">{{ $title }}</span>
        <x-rapidez::slideover.close
            :commandfor="$id"
            command="close"
            onclick="this.closest('nav')?.querySelectorAll('dialog[open]').forEach((dialog) => dialog.close())"
            :aria-label="__('Close')"
        />
    </x-rapidez::slideover.header>
    <div class="flex w-full flex-1 flex-col overflow-y-auto">
        <ul class="mt-5 flex flex-col divide-y border-y bg-white">
            @if ($hasParent && $parentUrl)
                <li>
                    <a href="{{ $parentUrl }}" class="normal flex items-center justify-between p-5 font-semibold">
                        @lang('Go to :item', ['item' => strtolower($title)])
                    </a>
                </li>
            @endif
            @foreach ($children ?: [] as $child)
                <li class="relative">
                    @if ($child['title'] ?? '')
                        <a href="{{ $child['url'] }}" class="flex items-center justify-between p-5 font-semibold">
                            {{ $child['title'] }}
                            @if ($child['children'])
                                <x-heroicon-o-chevron-right class="size-4" />
                            @endif
                        </a>
                    @endif
                    @if ($child['children'])
                        @php($childId = uniqid(Str::snake("{$child['title']}" ?? '')))
                        <button
                            type="button"
                            class="absolute inset-0 cursor-pointer"
                            commandfor="{{ $childId }}"
                            command="show-modal"
                            aria-label="{{ $child['title'] ?? '' }}"
                        ></button>
                        <x-rapidez-statamic::nav-layer
                            :id="$childId"
                            :children="$child['children'] ?? []"
                            :title="$child['title'] ?? ''"
                            :parent-url="$child['url']"
                            has-parent
                        />
                    @endif
                </li>
            @endforeach
        </ul>
        {{ $slot }}
    </div>
</x-rapidez::slideover>
