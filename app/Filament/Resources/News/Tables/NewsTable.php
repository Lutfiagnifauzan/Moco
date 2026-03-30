<?php

namespace App\Filament\Resources\News\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\DeleteAction;

use Filament\Tables\Table;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;

class NewsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('thumbnail')
                ->getStateUsing(fn ($record) => asset('storage/' . $record->thumbnail)),
                TextColumn::make('author.username'),
                TextColumn::make('newsCategory.title'),
                TextColumn::make('title'),
                TextColumn::make('slug'),
                ToggleColumn::make('is_featured'),

            ])
            ->filters([
                SelectFilter::make('author_id')
                        ->relationship('author','username')
                        ->label('Select Author'),
                SelectFilter::make('news_category_id')
                        ->relationship('newsCategory','title')
                        ->label('Select Category'),
            ])
            ->recordActions([
                EditAction::make('edit'),
                ViewAction::make('view'),
                DeleteAction::make('delate'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
