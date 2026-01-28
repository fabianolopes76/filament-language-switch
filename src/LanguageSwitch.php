<?php

namespace BezhanSalleh\FilamentLanguageSwitch;

use BezhanSalleh\FilamentLanguageSwitch\Enums\Placement;
use Closure;
use Filament\Facades\Filament;
use Filament\Support\Concerns\Configurable;
use Illuminate\Support\Facades\Route;

class LanguageSwitch
{
    use Configurable;

    protected array | Closure $locales = [];

    protected array | Closure $labels = [];

    protected array | Closure $flags = [];

    protected bool | Closure $flagsOnly = false;

    protected bool $circular = false;

    protected bool | Closure $visibleInsidePanels = true;

    protected bool | Closure $visibleOutsidePanels = false;

    protected array | Closure $excludes = [];

    protected array | Closure $outsidePanelRoutes = [
        'auth.login',
        'auth.profile',
        'auth.register',
    ];

    protected ?string $displayLocale = null;

    protected string $renderHook = 'panels::global-search.after';

    protected Placement $outsidePanelPlacement = Placement::TopLeft;

    public function locales(array | Closure $locales): static
    {
        $this->locales = $locales;

        return $this;
    }

    public function getLocales(): array
    {
        return $this->evaluate($this->locales);
    }

    public function labels(array | Closure $labels): static
    {
        $this->labels = $labels;

        return $this;
    }

    public function getLabels(): array
    {
        return $this->evaluate($this->labels);
    }

    public function flags(array | Closure $flags): static
    {
        $this->flags = $flags;

        return $this;
    }

    public function getFlags(): array
    {
        return $this->evaluate($this->flags);
    }

    public function flagsOnly(bool | Closure $condition = true): static
    {
        $this->flagsOnly = $condition;

        return $this;
    }

    public function isFlagsOnly(): bool
    {
        return $this->evaluate($this->flagsOnly);
    }

    public function circular(bool $condition = true): static
    {
        $this->circular = $condition;

        return $this;
    }

    public function isCircular(): bool
    {
        return $this->circular;
    }

    public function visible(bool | Closure $insidePanels = true, bool | Closure $outsidePanels = false): static
    {
        $this->visibleInsidePanels = $insidePanels;
        $this->visibleOutsidePanels = $outsidePanels;

        return $this;
    }

    public function isVisibleInsidePanels(): bool
    {
        return $this->evaluate($this->visibleInsidePanels)
            && count($this->getLocales()) > 1
            && $this->isCurrentPanelIncluded();
    }

    public function isVisibleOutsidePanels(): bool
    {
        return $this->evaluate($this->visibleOutsidePanels)
            && $this->isCurrentRouteIncluded()
            && $this->isCurrentPanelIncluded();
    }

    public function excludes(array | Closure $panels): static
    {
        $this->excludes = $panels;

        return $this;
    }

    public function getExcludes(): array
    {
        return $this->evaluate($this->excludes);
    }

    public function outsidePanelRoutes(array | Closure $routes): static
    {
        $this->outsidePanelRoutes = $routes;

        return $this;
    }

    public function getOutsidePanelRoutes(): array
    {
        return $this->evaluate($this->outsidePanelRoutes);
    }

    public function outsidePanelPlacement(Placement $placement): static
    {
        $this->outsidePanelPlacement = $placement;

        return $this;
    }

    public function getOutsidePanelPlacement(): Placement
    {
        return $this->outsidePanelPlacement;
    }

    public function displayLocale(?string $locale = null): static
    {
        $this->displayLocale = $locale;

        return $this;
    }

    public function getDisplayLocale(): ?string
    {
        return $this->displayLocale;
    }

    public function renderHook(string $hook): static
    {
        $this->renderHook = $hook;

        return $this;
    }

    public function getRenderHook(): string
    {
        return $this->renderHook;
    }

    public function getLabel(string $locale): string
    {
        $labels = $this->getLabels();

        if (isset($labels[$locale])) {
            return $labels[$locale];
        }

        return locale_get_display_name($locale, $this->getDisplayLocale() ?? app()->getLocale());
    }

    public function getFlag(string $locale): ?string
    {
        $flags = $this->getFlags();

        return $flags[$locale] ?? null;
    }

    public function getFlagOrFallback(string $locale): string
    {
        $flag = $this->getFlag($locale);

        if ($flag) {
            return $flag;
        }

        return $this->getLanguageBadge($locale);
    }

    public function getLanguageBadge(string $locale): string
    {
        $label = $this->getLabel($locale);
        $words = preg_split('/[\s()]+/', $label, -1, PREG_SPLIT_NO_EMPTY);

        if (count($words) >= 2) {
            return strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
        }

        return strtoupper(substr($label, 0, 2));
    }

    protected function isCurrentPanelIncluded(): bool
    {
        $excludes = $this->getExcludes();

        if (empty($excludes)) {
            return true;
        }

        $currentPanel = Filament::getCurrentPanel();

        if (! $currentPanel) {
            return true;
        }

        return ! in_array($currentPanel->getId(), $excludes);
    }

    protected function isCurrentRouteIncluded(): bool
    {
        $routes = $this->getOutsidePanelRoutes();
        $currentRoute = Route::currentRouteName();

        return in_array($currentRoute, $routes);
    }

    protected function evaluate(mixed $value): mixed
    {
        if ($value instanceof Closure) {
            return app()->call($value);
        }

        return $value;
    }
}
