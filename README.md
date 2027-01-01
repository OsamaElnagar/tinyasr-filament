<p align="center">
  <img src="art/cover.jpg" alt="TinyASR Dictation for Filament 5" width="100%">
</p>

<h1 align="center">TinyASR Dictation</h1>

<p align="center">
  <strong>On-device WebAssembly speech-to-text dictation for Filament 5.</strong><br>
  One-line <code>-&gt;dictatable()</code> fields · panel-aware context hints · zero server inference · dark mode ready.
</p>

<p align="center">
  <a href="https://packagist.org/packages/osamaelnagar/tinyasr-filament"><img src="https://img.shields.io/packagist/v/osamaelnagar/tinyasr-filament.svg?style=flat-square&label=packagist" alt="Latest Version on Packagist"></a>
  <a href="https://packagist.org/packages/osamaelnagar/tinyasr-filament"><img src="https://img.shields.io/packagist/dt/osamaelnagar/tinyasr-filament.svg?style=flat-square&label=downloads" alt="Total Downloads"></a>
  <img src="https://img.shields.io/badge/PHP-8.3+-777BB4?style=flat-square" alt="PHP 8.3+">
  <img src="https://img.shields.io/badge/Laravel-12%20%7C%2013-FF2D20?style=flat-square" alt="Laravel 12 | 13">
  <img src="https://img.shields.io/badge/Filament-5.x-F59E0B?style=flat-square" alt="Filament 5.x">
  <a href="https://github.com/OsamaElnagar/tinyasr-filament"><img src="https://img.shields.io/github/stars/OsamaElnagar/tinyasr-filament?style=flat-square&label=stars" alt="GitHub Stars"></a>
  <a href="LICENSE.md"><img src="https://img.shields.io/packagist/l/osamaelnagar/tinyasr-filament.svg?style=flat-square&label=license" alt="License MIT"></a>
</p>

> **Status:** stable `v0.1.x` release for Filament 5 and Livewire 4. Powered by [`osamaelnagar/tinyasr-laravel`](https://github.com/OsamaElnagar/tinyasr-laravel) — audio is transcribed 100% locally in the browser and never leaves the user's device. Requires HTTPS or `localhost`.

Filament 5 bridge for [`osamaelnagar/tinyasr-laravel`](https://github.com/OsamaElnagar/tinyasr-laravel): adds on-device WebAssembly speech dictation to Filament forms with a single `->dictatable()` call and automatic panel-aware context biasing.

## Installation

```bash
composer require osamaelnagar/tinyasr-filament
```

Publish and download the TinyASR assets (from the core package):

```bash
php artisan vendor:publish --tag=tinyasr-config
php artisan vendor:publish --tag=tinyasr-assets
php artisan tinyasr:assets
```

## Register the Plugin

Register `TinyasrPlugin` on any Filament 5 panel:

```php
use Filament\Panel;
use Tinyasr\Filament\TinyasrPlugin;

public function panel(Panel $panel): Panel
{
    return $panel
        ->plugin(
            TinyasrPlugin::make()
                ->language('ar-EG')
                ->contextTerms(['Invoice', 'Shipment', 'Warehouse'])
        );
}
```

## Make Any Form Field Dictatable

Use the `->dictatable()` macro on `TextInput`, `Textarea`, `MarkdownEditor`, or `RichEditor`:

```php
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;

TextInput::make('title')->dictatable(),
Textarea::make('notes')->dictatable(language: 'ar-EG'),
```

Or attach `DictationAction::make()` directly to any custom action slot:

```php
use Tinyasr\Filament\Actions\DictationAction;

TextInput::make('summary')
    ->suffixAction(DictationAction::make(language: 'ar-EG'))
```

## Panel-Aware Context Biasing

Enable the context route in `.env`:

```env
TINYASR_CONTEXT_ROUTE=true
```

`FilamentContextHintProvider` is automatically bound (unless you configure a custom `tinyasr.context.provider`). It supplies the panel brand name, active tenant name, registered Filament resource labels, and any custom `contextTerms()` configured on `TinyasrPlugin`.

## Testing

```bash
composer test
```

## License

MIT.
