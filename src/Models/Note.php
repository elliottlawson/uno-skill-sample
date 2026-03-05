<?php

declare(strict_types=1);

namespace UnoSkills\Sample\Models;

use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    protected $connection = 'skill_sample';

    protected $table = 'notes';

    protected $fillable = [
        'title',
        'content',
    ];
}
