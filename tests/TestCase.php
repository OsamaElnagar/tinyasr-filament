<?php

declare(strict_types=1);

namespace Tinyasr\Filament\Tests;

use Filament\FilamentServiceProvider;
use Filament\Support\SupportServiceProvider;
use Livewire\LivewireServiceProvider;
use Orchestra\Testbench\TestCase as OrchestraTestCase;
use Tinyasr\Filament\TinyasrFilamentServiceProvider;
use Tinyasr\TinyasrServiceProvider;

abstract class TestCase extends OrchestraTestCase
{
    /**
     * @return list<class-string>
     */
    protected function getPackageProviders($app): array
    {
        return [
            LivewireServiceProvider::class,
            SupportServiceProvider::class,
            FilamentServiceProvider::class,
            TinyasrServiceProvider::class,
            TinyasrFilamentServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('tinyasr.enabled', true);
        $app['config']->set('tinyasr.language', 'ar-EG');
    }
}
