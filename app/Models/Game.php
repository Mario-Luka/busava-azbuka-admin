<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Game extends Model
{
    protected $fillable = [
        'title',
        'folder_path',
        'slug',
        'instructions',
    ];

    protected static function booted(): void
    {
        static::deleting(function (Game $game) {
            if ($game->folder_path) {
                Storage::disk('public')->delete($game->folder_path);
            }
        });
    }
}
