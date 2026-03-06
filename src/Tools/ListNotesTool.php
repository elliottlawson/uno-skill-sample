<?php

declare(strict_types=1);

namespace UnoSkills\Sample\Tools;

use Prism\Prism\Facades\Tool as PrismTool;
use UnoSkills\Sample\Models\Note;

class ListNotesTool
{
    public static function definition(): PrismTool
    {
        return PrismTool::as('sample_list_notes')
            ->for('List all saved notes, optionally filtered by a search term')
            ->withStringParameter('search', 'Optional search term to filter notes by title or content')
            ->using(function (string $search = ''): string {
                $query = Note::query()->orderByDesc('created_at');

                if ($search !== '') {
                    $query->where(function ($q) use ($search) {
                        $q->where('title', 'like', "%{$search}%")
                            ->orWhere('content', 'like', "%{$search}%");
                    });
                }

                $notes = $query->limit(25)->get();

                if ($notes->isEmpty()) {
                    return $search
                        ? "No notes found matching \"{$search}\"."
                        : 'No notes saved yet.';
                }

                $lines = $notes->map(fn (Note $note) => "- [{$note->id}] **{$note->title}**: {$note->content}");

                return "Found {$notes->count()} note(s):\n" . $lines->implode("\n");
            });
    }
}
