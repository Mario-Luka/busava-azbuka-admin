<?php

namespace App\Filament\Widgets;

use App\Models\Game;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class GamesOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Games', Game::count())
                ->description('All uploaded games')
                ->color('primary'),

            Stat::make('Latest Game', optional(Game::latest()->first())->title ?? 'None')
                ->description('Most recently added')
                ->color('success'),

            Stat::make('Total Storage (MB)', $this->getTotalSize())
                ->description('All ZIP files combined')
                ->color('warning'),
        ];
    }

    private function getTotalSize(): float
    {
        return round(
            Game::all()->sum(function ($game) {
                return $game->folder_path
                    ? \Storage::disk('public')->size($game->folder_path)
                    : 0;
            }) / 1024 / 1024,
            2
        );
    }
}
