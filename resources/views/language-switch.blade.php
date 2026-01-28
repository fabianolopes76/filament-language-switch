@php
    $currentLocale = session('locale', config('app.locale'));
@endphp

<div
    x-data="{
        open: false,
        toggle() {
            this.open = !this.open
        },
        close() {
            this.open = false
        }
    }"
    @click.outside="close()"
    @keydown.escape.window="close()"
    class="relative"
>
    <button
        type="button"
        @click="toggle()"
        class="flex items-center gap-x-2 rounded-lg px-3 py-2 text-sm font-medium outline-none transition hover:bg-gray-500/5 focus:bg-gray-500/5 dark:hover:bg-gray-400/5 dark:focus:bg-gray-400/5"
    >
        @include('filament-language-switch::components.flag', ['locale' => $currentLocale])

        @if (!$languageSwitch->isFlagsOnly())
            <span class="text-gray-700 dark:text-gray-200">
                {{ $languageSwitch->getLabel($currentLocale) }}
            </span>
        @endif

        <x-filament::icon
            icon="heroicon-m-chevron-down"
            class="h-5 w-5 text-gray-500 dark:text-gray-400 transition-transform"
            x-bind:class="{ 'rotate-180': open }"
        />
    </button>

    <div
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="transform opacity-0 scale-95"
        x-transition:enter-end="transform opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="transform opacity-100 scale-100"
        x-transition:leave-end="transform opacity-0 scale-95"
        class="absolute z-10 mt-2 w-48 rounded-lg bg-white shadow-lg ring-1 ring-black ring-opacity-5 dark:bg-gray-900 dark:ring-white/10 max-h-60 overflow-y-auto"
        @if(app()->getLocale() === 'ar' || in_array(app()->getLocale(), ['ar', 'fa', 'he', 'ur']))
            style="left: 0;"
        @else
            style="right: 0;"
        @endif
    >
        <div class="py-1" role="menu" aria-orientation="vertical">
            @foreach($locales as $locale)
                <button
                    type="button"
                    wire:click="switchLocale('{{ $locale }}')"
                    @click="close()"
                    class="flex w-full items-center gap-x-3 px-4 py-2 text-sm transition hover:bg-gray-50 dark:hover:bg-white/5 {{ $locale === $currentLocale ? 'bg-gray-50 dark:bg-white/5' : '' }}"
                    role="menuitem"
                >
                    @include('filament-language-switch::components.flag', ['locale' => $locale])

                    @if (!$languageSwitch->isFlagsOnly())
                        <span class="text-gray-700 dark:text-gray-200">
                            {{ $languageSwitch->getLabel($locale) }}
                        </span>
                    @endif

                    @if ($locale === $currentLocale)
                        <x-filament::icon
                            icon="heroicon-m-check"
                            class="ml-auto h-5 w-5 text-primary-500"
                        />
                    @endif
                </button>
            @endforeach
        </div>
    </div>
</div>
