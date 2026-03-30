<?php

namespace App\Filament\Resources\Benners\Schemas;
use Filament\Forms\Components\Select;

use Filament\Schemas\Schema;

class BennersForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('news_id')
                ->relationship('news', 'title')
                ->required(),
            ]);
    }
}
