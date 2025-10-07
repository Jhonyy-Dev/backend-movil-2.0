<?php

namespace App\Filament\Resources\Migracions\Pages;

use App\Filament\Resources\Migracions\MigracionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMigracion extends EditRecord
{
    protected static string $resource = MigracionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
