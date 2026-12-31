<?php

declare(strict_types=1);

namespace Tinyasr\Filament\Support;

use Closure;
use Filament\Forms\Components\TextInput;
use Tinyasr\Filament\Actions\DictationAction;

/**
 * @mixin TextInput
 */
final class TextInputDictatableMixin
{
    /**
     * @return Closure(?string, array<string, mixed>): TextInput
     */
    public function dictatable(): Closure
    {
        return function (?string $language = null, array $options = []): TextInput {
            return $this->suffixAction(
                DictationAction::make(language: $language, options: $options)
            );
        };
    }
}
