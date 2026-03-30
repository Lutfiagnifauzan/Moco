<?php

namespace App\Filament\Resources\Benners\Pages;

use App\Filament\Resources\Benners\BennersResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBenners extends EditRecord
{
    protected static string $resource = BennersResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
