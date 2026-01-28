# Filament Language Switch - Filament 5 Compatible Fork

[![FILAMENT 5.x](https://img.shields.io/badge/FILAMENT-5.x-EBB304?style=for-the-badge)](https://filamentphp.com/docs/5.x/introduction/overview)
[![MIT License](https://img.shields.io/badge/License-MIT-green.svg?style=for-the-badge)](https://choosealicense.com/licenses/mit/)

A versatile and user-friendly Language Switch plugin designed for Filament Panels. This is a fork of [bezhanSalleh/filament-language-switch](https://github.com/bezhanSalleh/filament-language-switch) adapted for **Filament 5** and **Livewire 4**.

## Compatibility

| Package Version | Filament Version | Livewire Version |
| --- | --- | --- |
| This fork | v5.x | v4.x |

## Requirements

- PHP 8.2+
- Laravel 11.28+ or 12.0+
- Filament 5.0+
- Livewire 4.0+

## Installation

### Option 1: Install from your own repository

First, publish this package to your own repository, then install via composer:

```bash
composer require fabianolopes76/filament-language-switch
```

### Option 2: Install as a local package

1. Copy this folder to your Laravel project (e.g., `packages/filament-language-switch`)

2. Add the repository to your `composer.json`:

```json
{
    "repositories": [
        {
            "type": "path",
            "url": "packages/filament-language-switch"
        }
    ]
}
```

3. Install the package:

```bash
composer require fabianolopes76/filament-language-switch:@dev
```

### Theme Configuration

The plugin follows Filament's theming rules. Add the following line to your `theme.css` file:

```css
@source '../../../../vendor/fabianolopes76/filament-language-switch/resources/views/**/*.blade.php';
```

Or if using as a local package:

```css
@source '../../../../packages/filament-language-switch/resources/views/**/*.blade.php';
```

Then build your theme:

```bash
npm run build
```

## Usage

Configure the plugin in a service provider's `boot()` method (e.g., `AppServiceProvider`):

```php
use BezhanSalleh\FilamentLanguageSwitch\LanguageSwitch;

class AppServiceProvider extends ServiceProvider
{
    public function boot()
    {
        LanguageSwitch::configureUsing(function (LanguageSwitch $switch) {
            $switch
                ->locales(['ar', 'en', 'fr', 'pt_BR']);
        });
    }
}
```

## Configuration Options

### Locales

Define the available locales:

```php
$switch->locales(['en', 'fr', 'de', 'es']);
```

### Custom Labels

```php
$switch
    ->locales(['en', 'pt_BR', 'pt_PT'])
    ->labels([
        'pt_BR' => 'Português (BR)',
        'pt_PT' => 'Português (PT)',
    ]);
```

### Custom Flags

```php
$switch->flags([
    'ar' => asset('flags/saudi-arabia.svg'),
    'fr' => asset('flags/france.svg'),
    'en' => asset('flags/usa.svg'),
]);
```

### Flags Only (no text labels)

```php
$switch
    ->flags([...])
    ->flagsOnly();
```

### Circular Flags/Badges

```php
$switch->circular();
```

### Visibility Control

```php
// Show inside panels (default: true) and outside panels
$switch->visible(insidePanels: true, outsidePanels: true);
```

### Outside Panel Routes

Define routes where the switch appears outside panels:

```php
$switch->outsidePanelRoutes([
    'login',
    'register',
    'profile',
]);
```

### Outside Panel Placement

```php
use BezhanSalleh\FilamentLanguageSwitch\Enums\Placement;

$switch->outsidePanelPlacement(Placement::BottomRight);
```

Available placements:
- `Placement::TopLeft` (default)
- `Placement::TopCenter`
- `Placement::TopRight`
- `Placement::BottomLeft`
- `Placement::BottomCenter`
- `Placement::BottomRight`

### Exclude Panels

```php
$switch->excludes(['admin', 'customer']);
```

### Custom Render Hook

```php
$switch->renderHook('panels::global-search.before');
```

### Display Locale

Set the locale used for generating labels:

```php
$switch->displayLocale('fr');
```

## Events

Listen to locale changes:

```php
use BezhanSalleh\FilamentLanguageSwitch\Events\LocaleChanged;
use Illuminate\Support\Facades\Event;

Event::listen(function (LocaleChanged $event) {
    // $event->locale - new locale
    // $event->previousLocale - previous locale
});
```

## Middleware

To apply the locale on each request, add this middleware to your panel or route group:

```php
// app/Http/Middleware/SetLocale.php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        $locale = session('locale', config('app.locale'));
        app()->setLocale($locale);
        
        return $next($request);
    }
}
```

Register it in your Panel Provider:

```php
public function panel(Panel $panel): Panel
{
    return $panel
        // ...
        ->middleware([
            \App\Http\Middleware\SetLocale::class,
        ]);
}
```

## Outside Panel Rendering

To render the language switch outside of Filament panels, add the directive to your Blade layout:

```blade
@filamentLanguageSwitch
```

## Publishing Views

To customize the views:

```bash
php artisan vendor:publish --tag="filament-language-switch-views"
```

## Credits

- [Bezhan Salleh](https://github.com/bezhanSalleh) - Original package author
- [All Contributors](https://github.com/bezhanSalleh/filament-language-switch/contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.

## Original Repository

This is a fork adapted for Filament 5. The original repository is:
[https://github.com/bezhanSalleh/filament-language-switch](https://github.com/bezhanSalleh/filament-language-switch)
