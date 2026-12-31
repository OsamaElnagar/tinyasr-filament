<?php

declare(strict_types=1);

namespace Tinyasr\Filament;

use Filament\Facades\Filament;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Illuminate\Support\ServiceProvider;
use Tinyasr\Context\NullContextHintProvider;
use Tinyasr\Contracts\ContextHintProvider;
use Tinyasr\Filament\Context\FilamentContextHintProvider;
use Tinyasr\Filament\Support\HintDictatableMixin;
use Tinyasr\Filament\Support\TextInputDictatableMixin;

/**
 * Filament 5 bridge service provider for TinyASR.
 *
 * - binds the panel-aware FilamentContextHintProvider when no custom provider is configured;
 * - registers the `->dictatable()` macro on Filament text form components;
 * - registers the `tinyasr-filament` view namespace.
 */
final class TinyasrFilamentServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'tinyasr-filament');

        if (class_exists(Filament::class) && ! $this->hasCustomContextProvider()) {
            $this->app->bind(ContextHintProvider::class, FilamentContextHintProvider::class);
        }
    }

    public function boot(): void
    {
        self::registerFormMacros();

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../resources/views' => resource_path('views/vendor/tinyasr-filament'),
            ], ['tinyasr-filament', 'tinyasr-filament-views']);
        }
    }

    private static function registerFormMacros(): void
    {
        if (class_exists(TextInput::class) && ! TextInput::hasMacro('dictatable')) {
            TextInput::mixin(new TextInputDictatableMixin);
        }

        foreach ([Textarea::class, MarkdownEditor::class, RichEditor::class] as $componentClass) {
            if (class_exists($componentClass) && ! $componentClass::hasMacro('dictatable')) {
                $componentClass::mixin(new HintDictatableMixin);
            }
        }
    }

    private function hasCustomContextProvider(): bool
    {
        $configured = config('tinyasr.context.provider');

        return is_string($configured)
            && $configured !== ''
            && $configured !== NullContextHintProvider::class;
    }
}
