<?php

namespace App\Filament\Resources\NotificacionProgramadas\Pages;

use App\Filament\Resources\NotificacionProgramadas\NotificacionProgramadaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListNotificacionProgramadas extends ListRecords
{
    protected static string $resource = NotificacionProgramadaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
