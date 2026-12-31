<?php

declare(strict_types=1);

use Filament\Actions\Action;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Tinyasr\Filament\Actions\DictationAction;

it('creates a configured Filament dictation action', function () {
    $action = DictationAction::make(language: 'ar-EG', autoSendOnEou: true);

    expect($action)->toBeInstanceOf(Action::class)
        ->and($action->getName())->toBe('dictate')
        ->and($action->getExtraAttributes())->toMatchArray([
            'data-tinyasr-action' => '1',
            'aria-pressed' => 'false',
        ])
        ->and($action->getAlpineClickHandler())->toContain('window.TinyASRFilament.toggle')
        ->and($action->getAlpineClickHandler())->toContain('ar-EG');
});

it('registers the dictatable macro on TextInput, Textarea, MarkdownEditor, and RichEditor', function () {
    expect(TextInput::hasMacro('dictatable'))->toBeTrue()
        ->and(Textarea::hasMacro('dictatable'))->toBeTrue()
        ->and(MarkdownEditor::hasMacro('dictatable'))->toBeTrue()
        ->and(RichEditor::hasMacro('dictatable'))->toBeTrue();

    $input = TextInput::make('title')->dictatable('ar-EG');
    $textarea = Textarea::make('notes')->dictatable();
    $markdown = MarkdownEditor::make('body')->dictatable();
    $rich = RichEditor::make('content')->dictatable();

    expect($input->getSuffixActions())->toHaveKey('dictate')
        ->and(collect($textarea->getHintActions())->map->getName()->all())->toContain('dictate')
        ->and(collect($markdown->getHintActions())->map->getName()->all())->toContain('dictate')
        ->and(collect($rich->getHintActions())->map->getName()->all())->toContain('dictate');
});
