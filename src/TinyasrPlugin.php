<?php

declare(strict_types=1);

namespace Tinyasr\Filament;

use Closure;
use Filament\Contracts\Plugin;
use Filament\Panel;
use Filament\View\PanelsRenderHook;
use Illuminate\Contracts\View\Factory as ViewFactory;
use Illuminate\Contracts\View\View;
use Tinyasr\Facades\Tinyasr;

/**
 * Registers the TinyASR on-device dictation bridge on a Filament 5 panel.
 *
 *     ->plugin(\Tinyasr\Filament\TinyasrPlugin::make())
 */
final class TinyasrPlugin implements Plugin
{
    private ?string $language = null;

    private ?string $model = null;

    private bool $contextHintsEnabled = true;

    /** @var list<string>|Closure(): list<string> */
    private array|Closure $contextTerms = [];

    private ?float $contextScore = null;

    public static function make(): static
    {
        /** @var static */
        return app(self::class);
    }

    public static function get(): static
    {
        /** @var static */
        return filament(app(self::class)->getId());
    }

    public function getId(): string
    {
        return 'tinyasr';
    }

    public function language(?string $language): static
    {
        $this->language = $language;

        return $this;
    }

    public function getLanguage(): ?string
    {
        return $this->language;
    }

    public function model(?string $model): static
    {
        $this->model = $model;

        return $this;
    }

    public function getModel(): ?string
    {
        return $this->model;
    }

    public function contextHints(bool $enabled = true): static
    {
        $this->contextHintsEnabled = $enabled;

        return $this;
    }

    public function hasContextHints(): bool
    {
        return $this->contextHintsEnabled;
    }

    /**
     * @param  list<string>|Closure(): list<string>  $terms
     */
    public function contextTerms(array|Closure $terms): static
    {
        $this->contextTerms = $terms;

        return $this;
    }

    /**
     * @return list<string>
     */
    public function resolveContextTerms(): array
    {
        $terms = $this->contextTerms instanceof Closure
            ? ($this->contextTerms)()
            : $this->contextTerms;

        $normalized = [];

        foreach ($terms as $term) {
            $trimmed = trim($term);

            if ($trimmed !== '') {
                $normalized[] = $trimmed;
            }
        }

        return array_values(array_unique($normalized));
    }

    public function contextScore(?float $score): static
    {
        $this->contextScore = $score;

        return $this;
    }

    public function getContextScore(): ?float
    {
        return $this->contextScore;
    }

    /**
     * Client-side configuration overrides for this panel.
     *
     * @return array<string, mixed>
     */
    public function clientConfigOverrides(): array
    {
        $overrides = [];

        if ($this->language !== null && trim($this->language) !== '') {
            $overrides['language'] = trim($this->language);
        }

        if ($this->model !== null && trim($this->model) !== '') {
            $overrides['model'] = trim($this->model);
        }

        return $overrides;
    }

    public function register(Panel $panel): void
    {
        /** @var view-string $viewName */
        $viewName = 'tinyasr-filament::scripts';

        $panel->renderHook(
            PanelsRenderHook::BODY_END,
            fn (): View|string => Tinyasr::isEnabled()
                ? app(ViewFactory::class)->make($viewName, [
                    'configOverrides' => $this->clientConfigOverrides(),
                ])
                : '',
        );
    }

    public function boot(Panel $panel): void
    {
        //
    }
}
