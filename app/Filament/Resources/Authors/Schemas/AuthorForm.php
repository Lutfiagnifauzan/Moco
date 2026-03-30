<?php

namespace App\Filament\Resources\Authors\Schemas;

use Dom\Text;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TextArea;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;

class AuthorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                ->relationship('user','name')
                ->required()
                ->searchable()
                ->preload(),
                TextInput::make('username'),
                FileUpload::make('avatar')
                ->disk('public')
                ->directory('avatar'),
                TextArea::make('bio'),

            ]);
    }
}
