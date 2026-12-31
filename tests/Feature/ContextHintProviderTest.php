<?php

declare(strict_types=1);

use Filament\Facades\Filament;
use Filament\Panel;
use Illuminate\Http\Request;
use Tinyasr\Contracts\ContextHintProvider;
use Tinyasr\Filament\Context\FilamentContextHintProvider;
use Tinyasr\Filament\TinyasrPlugin;

it('binds FilamentContextHintProvider by default', function () {
    expect(app(ContextHintProvider::class))->toBeInstanceOf(FilamentContextHintProvider::class);
});

it('returns empty hints when no Filament panel is active', function () {
    Filament::setCurrentPanel(null);

    $provider = app(FilamentContextHintProvider::class);

    expect($provider->hints(Request::create('/tinyasr/context')))->toBe([]);
});

it('resolves panel brand name, plugin context terms, and custom score', function () {
    $plugin = TinyasrPlugin::make()
        ->contextTerms(fn (): array => ['Cobb 500', 'Ross 308'])
        ->contextScore(2.0);

    $panel = Panel::make()
        ->id('admin')
        ->brandName('NewFarm ERP')
        ->plugin($plugin);

    Filament::setCurrentPanel($panel);

    $hints = app(FilamentContextHintProvider::class)->hints(Request::create('/tinyasr/context'));

    expect($hints['title'])->toBe('NewFarm ERP')
        ->and($hints['terms'])->toBe(['Cobb 500', 'Ross 308'])
        ->and($hints['description'])->toContain('Cobb 500')
        ->and($hints['score'])->toBe(2.0);

    Filament::setCurrentPanel(null);
});

it('returns empty hints when contextHints is disabled on the plugin', function () {
    $plugin = TinyasrPlugin::make()->contextHints(false);

    $panel = Panel::make()
        ->id('admin')
        ->brandName('NewFarm ERP')
        ->plugin($plugin);

    Filament::setCurrentPanel($panel);

    expect(app(FilamentContextHintProvider::class)->hints(Request::create('/tinyasr/context')))
        ->toBe([]);

    Filament::setCurrentPanel(null);
});
