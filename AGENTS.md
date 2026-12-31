# TinyASR for Filament (`osamaelnagar/tinyasr-filament`)

Filament 5 bridge for `osamaelnagar/tinyasr-laravel`.

## Architecture

- `src/TinyasrPlugin.php`: Filament `Plugin` that injects `tinyasr-filament::scripts` via `PanelsRenderHook::BODY_END` and holds panel-level language, model, and context hint overrides.
- `src/Context/FilamentContextHintProvider.php`: Implements `Tinyasr\Contracts\ContextHintProvider` using the active Filament panel (brand name, tenant name, registered resources, and plugin terms).
- `src/Actions/DictationAction.php`: Builds a Filament 5 `Action` with microphone icon and Alpine click handler wired to `window.TinyASRFilament.toggle(...)`.
- `src/TinyasrFilamentServiceProvider.php`: Binds `FilamentContextHintProvider` when no custom provider is configured and registers the `->dictatable()` macro on `TextInput`, `Textarea`, `MarkdownEditor`, and `RichEditor`.
- `resources/views/scripts.blade.php`: Renders `@tinyasr` boot script with panel overrides plus the `window.TinyASRFilament` Livewire/Alpine DOM bridge.

## Quick Commands

- Full validation: `composer test`
- Formatting check: `composer lint:check`
- Static analysis: `composer analyse`
- Pest tests: `composer test:unit`
