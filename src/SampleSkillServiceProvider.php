<?php

declare(strict_types=1);

namespace UnoSkills\Sample;

use App\Services\SkillDatabaseManager;
use App\Services\SkillRegistry;
use Illuminate\Support\ServiceProvider;

class SampleSkillServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/sample.php', 'skills.sample');
    }

    public function boot(): void
    {
        if (! config('skills.sample.enabled', true)) {
            return;
        }

        $this->app->make(SkillDatabaseManager::class)
            ->connectionFor('sample');

        $this->app->make(SkillRegistry::class)
            ->register($this->app->make(SampleSkill::class));
    }
}
