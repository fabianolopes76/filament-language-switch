<?php

namespace BezhanSalleh\FilamentLanguageSwitch;

use BezhanSalleh\FilamentLanguageSwitch\Http\Livewire\SwitchLanguage;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\Facades\Blade;
use Livewire\Livewire;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class FilamentLanguageSwitchServiceProvider extends PackageServiceProvider
{
    public static string $name = 'filament-language-switch';

    public static string $viewNamespace = 'filament-language-switch';

    public function configurePackage(Package $package): void
    {
        $package
            ->name(static::$name)
            ->hasViews(static::$viewNamespace);
    }

    public function packageRegistered(): void
    {
        $this->app->singleton(LanguageSwitch::class, fn (): LanguageSwitch => new LanguageSwitch());
    }

    public function packageBooted(): void
    {
        // Register Livewire component
        Livewire::component('switch-language', SwitchLanguage::class);

        // Render in panels
        FilamentView::registerRenderHook(
            name: LanguageSwitch::make()->getRenderHook(),
            hook: fn (): string => Blade::render('@livewire(\'switch-language\', [\'isOutsidePanel\' => false])'),
            scopes: $this->getRenderHookScopes(),
        );

        // Render outside panels
        Blade::directive('filamentLanguageSwitch', function () {
            return "<?php echo view('filament-language-switch::outside-panel')->render(); ?>";
        });
    }

    protected function getRenderHookScopes(): array
    {
        $excludes = LanguageSwitch::make()->getExcludes();

        if (empty($excludes)) {
            return [];
        }

        $scopes = [];

        foreach (filament()->getPanels() as $panel) {
            if (! in_array($panel->getId(), $excludes)) {
                $scopes[] = $panel;
            }
        }

        return $scopes;
    }
}
