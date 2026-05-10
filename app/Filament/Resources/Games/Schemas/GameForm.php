<?php

namespace App\Filament\Resources\Games\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class GameForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(
                        fn ($set, ?string $state) => $set('slug', Str::slug($state))
                    ),

                Hidden::make('slug'),

                FileUpload::make('folder_path')
                    ->label('Unity WebGL ZIP')
                    ->directory('games')
                    ->disk('public')
                    ->visibility('public')
                    ->acceptedFileTypes([
                        'application/zip',
                        'application/x-zip-compressed',
                    ])
                    ->preserveFilenames(),

                RichEditor::make('instructions')
                    ->label('Game Instructions')
                    ->toolbarButtons([
                        'bold',
                        'italic',
                        'underline',
                        'strike',
                        'bulletList',
                        'orderedList',
                        'h2',
                        'h3',
                        'blockquote',
                        'link',
                        'undo',
                        'redo',
                    ])
                    ->nullable()
                    ->columnSpanFull(),


            ]);
    }
}
