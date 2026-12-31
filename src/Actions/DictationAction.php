<?php

declare(strict_types=1);

namespace Tinyasr\Filament\Actions;

use Filament\Actions\Action;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Js;

/**
 * Filament 5 form action that attaches an on-device TinyASR dictation toggle
 * button to any TextInput, Textarea, MarkdownEditor, or RichEditor.
 */
final class DictationAction
{
    /**
     * @param  array<string, mixed>  $options
     */
    public static function make(
        string $name = 'dictate',
        ?string $language = null,
        ?bool $autoSendOnEou = null,
        array $options = [],
    ): Action {
        $payload = array_filter(array_merge([
            'language' => $language,
            'autoSendOnEou' => $autoSendOnEou,
        ], $options), static fn (mixed $value): bool => $value !== null);

        return Action::make($name)
            ->label(__('Dictate'))
            ->icon(Heroicon::OutlinedMicrophone)
            ->iconButton()
            ->color('gray')
            ->tooltip(__('Dictate with voice (on-device)'))
            ->extraAttributes([
                'data-tinyasr-action' => '1',
                'aria-pressed' => 'false',
            ], merge: true)
            ->alpineClickHandler(
                'window.TinyASRFilament && window.TinyASRFilament.toggle($el, '.Js::from($payload).')'
            );
    }
}
