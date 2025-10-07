<?php

namespace App\Filament\Resources\NotificacionProgramadas\Pages;

use App\Filament\Resources\NotificacionProgramadas\NotificacionProgramadaResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditNotificacionProgramada extends EditRecord
{
    protected static string $resource = NotificacionProgramadaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
