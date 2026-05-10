<?php

namespace App\Filament\Resources\Games\Tables;

use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GamesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('instructions')
                    ->label('Instructions Preview')
                    ->html()
                    ->formatStateUsing(fn(?string $state) => Str::limit(strip_tags($state), 120))
                    ->wrap()
                    ->toggleable(),

                TextColumn::make('folder_path')
                    ->label('Game Size')
                    ->formatStateUsing(function (?string $state) {
                        if (!$state) {
                            return '—';
                        }

                        $disk = Storage::disk('public');

                        if (!$disk->exists($state)) {
                            return 'Missing File';
                        }

                        return round($disk->size($state) / 1024 / 1024, 2) . ' MB';
                    })
                    ->badge()
                    ->color('success'),

                TextColumn::make('slug')
                    ->fontFamily('mono')
                    ->color('gray'),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                DeleteBulkAction::make(),
            ]);
    }
}
