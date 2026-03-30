<?php

namespace App\Filament\Resources\Benners;

use App\Filament\Resources\Benners\Pages\CreateBenners;
use App\Filament\Resources\Benners\Pages\EditBenners;
use App\Filament\Resources\Benners\Pages\ListBenners;
use App\Filament\Resources\Benners\Schemas\BennersForm;
use App\Filament\Resources\Benners\Tables\BennersTable;
use App\Models\Benners;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BennersResource extends Resource
{
    protected static ?string $model = Benners::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Photo;

    protected static ?string $recordTitleAttribute = 'Benners';

        public static function canViewAny():bool
    {
        return auth()->user()->isAdmin();
    }
    public static function canCreate():bool
    {
        return auth()->user()->isAdmin();
    }


    public static function form(Schema $schema): Schema
    {
        return BennersForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BennersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBenners::route('/'),
            'create' => CreateBenners::route('/create'),
            'edit' => EditBenners::route('/{record}/edit'),
        ];
    }
}
