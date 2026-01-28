<?php

namespace BezhanSalleh\FilamentLanguageSwitch\Http\Livewire;

use BezhanSalleh\FilamentLanguageSwitch\Events\LocaleChanged;
use BezhanSalleh\FilamentLanguageSwitch\LanguageSwitch;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class SwitchLanguage extends Component
{
    public bool $isOutsidePanel = false;

    public function switchLocale(string $locale): void
    {
        $previousLocale = session('locale', config('app.locale'));

        session()->put('locale', $locale);
        app()->setLocale($locale);

        event(new LocaleChanged($locale, $previousLocale));

        $this->redirect(request()->header('Referer', url()->previous()));
    }

    public function render(): View
    {
        $languageSwitch = LanguageSwitch::make();

        if ($this->isOutsidePanel) {
            if (! $languageSwitch->isVisibleOutsidePanels()) {
                return view('filament-language-switch::empty');
            }
        } else {
            if (! $languageSwitch->isVisibleInsidePanels()) {
                return view('filament-language-switch::empty');
            }
        }

        return view('filament-language-switch::language-switch', [
            'locales' => $languageSwitch->getLocales(),
            'currentLocale' => session('locale', config('app.locale')),
            'languageSwitch' => $languageSwitch,
        ]);
    }
}
