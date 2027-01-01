# TinyASR for Filament 5 (`osamaelnagar/tinyasr-filament`)

![TinyASR Dictation Cover](art/cover.jpg)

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
