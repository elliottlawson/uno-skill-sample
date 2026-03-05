# Sample Skill for Uno

A sample native skill package that demonstrates the Uno pluggable skill architecture.

## What it does

Provides two tools:
- **sample_save_note** — Save a note with a title and content
- **sample_list_notes** — List saved notes with optional search

Notes are stored in an isolated SQLite database managed by Uno's `SkillDatabaseManager`.

## Installation

```bash
# From the Uno bot directory
php artisan skill:install native:uno-skills/sample
```

Or install via the Settings > Skills UI.

## Architecture

This package demonstrates:
- **Service provider** — registers the database connection and skill
- **Skill class** — implements the `Skill` contract with tools, triggers, and system prompt
- **Isolated storage** — uses its own SQLite database (`storage/skills/sample/database.sqlite`)
- **Prism tools** — tool definitions using `PrismTool::as()`
- **Config** — mergeable config with environment variable overrides

## Configuration

```env
SKILL_SAMPLE_ENABLED=true
SKILL_SAMPLE_MAX_NOTES=100
```
