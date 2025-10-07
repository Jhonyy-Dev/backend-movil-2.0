<?php

namespace App\Filament\Resources\Migracions\Pages;

use App\Filament\Resources\Migracions\MigracionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMigracions extends ListRecords
{
    protected static string $resource = MigracionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
