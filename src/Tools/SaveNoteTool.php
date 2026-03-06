<?php

declare(strict_types=1);

namespace UnoSkills\Sample\Tools;

use Prism\Prism\Facades\Tool as PrismTool;
use UnoSkills\Sample\Models\Note;

class SaveNoteTool
{
    public static function definition(): PrismTool
    {
        return PrismTool::as('sample_save_note')
            ->for('Save a note with a title and content')
            ->withStringParameter('title', 'The title of the note')
            ->withStringParameter('content', 'The content of the note')
            ->using(function (string $title, string $content): string {
                $maxNotes = config('skills.sample.max_notes', 100);
                $count = Note::count();

                if ($count >= $maxNotes) {
                    return "Cannot save note: maximum of {$maxNotes} notes reached. Delete some notes first.";
                }

                $note = Note::create([
                    'title' => $title,
                    'content' => $content,
                ]);

                return "Note saved: \"{$note->title}\" (ID: {$note->id})";
            });
    }
}
