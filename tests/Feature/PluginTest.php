<?php

declare(strict_types=1);

use Filament\Panel;
use Filament\View\PanelsRenderHook;
use Tinyasr\Filament\TinyasrPlugin;

it('registers the tinyasr plugin and configures fluent options', function () {
    $plugin = TinyasrPlugin::make()
        ->language('ar-Gulf')
        ->model('ar.tzf')
        ->contextHints(true)
        ->contextTerms(['  Invoice ', 'Shipment', 'Invoice', ''])
        ->contextScore(2.2);

    expect($plugin->getId())->toBe('tinyasr')
        ->and($plugin->getLanguage())->toBe('ar-Gulf')
        ->and($plugin->getModel())->toBe('ar.tzf')
        ->and($plugin->hasContextHints())->toBeTrue()
        ->and($plugin->resolveContextTerms())->toBe(['Invoice', 'Shipment'])
        ->and($plugin->getContextScore())->toBe(2.2)
        ->and($plugin->clientConfigOverrides())->toBe([
            'language' => 'ar-Gulf',
            'model' => 'ar.tzf',
        ]);
});

it('registers the BODY_END render hook on the panel and renders scripts with overrides', function () {
    $plugin = TinyasrPlugin::make()->language('en');
    $panel = Panel::make()->id('admin')->plugin($plugin);

    expect($panel->hasPlugin('tinyasr'))->toBeTrue();

    $rendered = view('tinyasr-filament::scripts', [
        'configOverrides' => $plugin->clientConfigOverrides(),
    ])->render();

    expect($rendered)
        ->toContain('id="tinyasr-config"')
        ->toContain('"language":"en"')
        ->toContain('global.TinyASRFilament')
        ->and(PanelsRenderHook::BODY_END)->toBeString();
});
