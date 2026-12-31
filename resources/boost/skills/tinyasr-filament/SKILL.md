---
name: tinyasr-filament
description: Filament 5 integration for osamaelnagar/tinyasr-laravel (on-device TinyASR speech dictation).
---

# TinyASR for Filament 5

Use `osamaelnagar/tinyasr-filament` to add on-device speech dictation to Filament 5 panels and forms.

## Usage

1. Register `Tinyasr\Filament\TinyasrPlugin::make()` on your Filament `Panel`.
2. Add `->dictatable()` to `TextInput`, `Textarea`, `MarkdownEditor`, or `RichEditor` fields, or attach `Tinyasr\Filament\Actions\DictationAction::make()`.
3. Enable `TINYASR_CONTEXT_ROUTE=true` to feed panel brand, tenant, resource labels, and `contextTerms()` into TinyASR context biasing automatically.
