<?php

namespace App\Filament\Resources\Authors\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Table;

use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;

use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\TextColumn;




class AuthorsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('avatar')
                ->getStateUsing(fn ($record) => asset('storage/' . $record->avatar))
                ->circular(),
                TextColumn::make('user.name'),
                TextColumn::make('username'),
                TextColumn::make('bio'),
            ])
            ->filters([
               
            ])
            ->recordActions([
                EditAction::make('edit'),
                ViewAction::make('view'),
                DeleteAction::make('delate'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
