<?php

declare(strict_types=1);

namespace UnoSkills\Sample;

use App\Contracts\Skill;
use App\Enums\DangerLevel;
use UnoSkills\Sample\Tools\SaveNoteTool;
use UnoSkills\Sample\Tools\ListNotesTool;

class SampleSkill implements Skill
{
    public function name(): string
    {
        return 'sample';
    }

    public function description(): string
    {
        return 'A sample skill that stores and retrieves notes';
    }

    public function dangerLevel(): DangerLevel
    {
        return DangerLevel::Safe;
    }

    public function tools(): array
    {
        return [
            SaveNoteTool::definition(),
            ListNotesTool::definition(),
        ];
    }

    public function isConfigured(): bool
    {
        return config('skills.sample.enabled', true);
    }

    public function configurationRequirements(): array
    {
        return [];
    }

    public function triggers(): array
    {
        return ['note', 'notes', 'sample', 'remember this', 'save this'];
    }

    public function alwaysLoad(): bool
    {
        return false;
    }

    public function systemPrompt(): ?string
    {
        return <<<'PROMPT'
## Sample Skill — Notes

You have a simple notes tool available. Use `sample_save_note` to save a note
with a title and content. Use `sample_list_notes` to retrieve saved notes.

These notes persist across conversations in the skill's own database.
PROMPT;
    }
}
