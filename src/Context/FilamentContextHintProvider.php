<?php

declare(strict_types=1);

namespace Tinyasr\Filament\Context;

use Filament\Facades\Filament;
use Filament\Models\Contracts\HasName;
use Filament\Panel;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Http\Request;
use Throwable;
use Tinyasr\Contracts\ContextHintProvider;
use Tinyasr\Filament\TinyasrPlugin;

/**
 * Resolves panel-aware context hints (brand name, active tenant, registered
 * Filament resources, and custom plugin terms) for TinyASR context biasing.
 */
final class FilamentContextHintProvider implements ContextHintProvider
{
    public function hints(Request $request): array
    {
        if (! class_exists(Filament::class)) {
            return [];
        }

        $panel = Filament::getCurrentPanel();

        if (! $panel instanceof Panel) {
            return [];
        }

        $plugin = $this->resolvePlugin($panel);

        if ($plugin instanceof TinyasrPlugin && ! $plugin->hasContextHints()) {
            return [];
        }

        $title = $this->extractBrandName($panel);
        $caption = $this->extractTenantName();
        $resourceTerms = $this->extractResourceLabels($panel);
        $pluginTerms = $plugin instanceof TinyasrPlugin ? $plugin->resolveContextTerms() : [];

        $terms = array_values(array_unique(array_merge($pluginTerms, $resourceTerms)));

        $hints = [
            'title' => $title,
            'description' => implode(', ', array_slice($terms, 0, 20)),
            'caption' => $caption,
            'terms' => $terms,
        ];

        if ($plugin instanceof TinyasrPlugin && $plugin->getContextScore() !== null) {
            $hints['score'] = $plugin->getContextScore();
        }

        return $hints;
    }

    private function resolvePlugin(Panel $panel): ?TinyasrPlugin
    {
        if (! $panel->hasPlugin('tinyasr')) {
            return null;
        }

        $plugin = $panel->getPlugin('tinyasr');

        return $plugin instanceof TinyasrPlugin ? $plugin : null;
    }

    private function extractBrandName(Panel $panel): string
    {
        $brand = $panel->getBrandName();

        if ($brand instanceof Htmlable) {
            return trim(strip_tags($brand->toHtml()));
        }

        return trim($brand);
    }

    private function extractTenantName(): string
    {
        try {
            $tenant = Filament::getTenant();
        } catch (Throwable) {
            return '';
        }

        if ($tenant === null) {
            return '';
        }

        if ($tenant instanceof HasName) {
            $tenantName = $tenant->getFilamentName();

            return $tenantName instanceof Htmlable
                ? trim(strip_tags($tenantName->toHtml()))
                : trim($tenantName);
        }

        $name = $tenant->getAttribute('name');

        return is_string($name) ? trim($name) : '';
    }

    /**
     * @return list<string>
     */
    private function extractResourceLabels(Panel $panel): array
    {
        $labels = [];

        foreach ($panel->getResources() as $resource) {
            if (! class_exists($resource)) {
                continue;
            }

            if (method_exists($resource, 'getPluralModelLabel')) {
                try {
                    $label = $resource::getPluralModelLabel();

                    if (is_string($label) && trim($label) !== '') {
                        $labels[] = trim($label);
                    }
                } catch (Throwable) {
                    // Skip resources that require runtime state to compute labels.
                }
            }
        }

        return array_values(array_unique($labels));
    }
}
