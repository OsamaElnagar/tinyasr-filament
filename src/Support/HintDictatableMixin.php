<?php

declare(strict_types=1);

namespace Tinyasr\Filament\Support;

use Closure;
use Filament\Forms\Components\Textarea;
use Tinyasr\Filament\Actions\DictationAction;

/**
 * @mixin Textarea
 */
final class HintDictatableMixin
{
    /**
     * @return Closure(?string, array<string, mixed>): mixed
     */
    public function dictatable(): Closure
    {
        return function (?string $language = null, array $options = []): mixed {
            return $this->hintAction(
                DictationAction::make(language: $language, options: $options)
            );
        };
    }
}
