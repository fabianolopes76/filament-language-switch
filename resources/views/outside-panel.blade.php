@php
    $languageSwitch = \BezhanSalleh\FilamentLanguageSwitch\LanguageSwitch::make();
    $placement = $languageSwitch->getOutsidePanelPlacement();
@endphp

@if ($languageSwitch->isVisibleOutsidePanels())
    <div class="fixed z-50 {{ $placement->getClasses() }}">
        @livewire('switch-language', ['isOutsidePanel' => true])
    </div>
@endif
