<?php

namespace App\Filament\Resources\NotificacionProgramadas\Pages;

use App\Filament\Resources\NotificacionProgramadas\NotificacionProgramadaResource;
use Filament\Resources\Pages\CreateRecord;

class CreateNotificacionProgramada extends CreateRecord
{
    protected static string $resource = NotificacionProgramadaResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
      
        return $data;
    }

    protected function afterCreate(): void
    {
     

    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getFormActions(): array
    {
        return [
            $this->getCreateFormAction()
                        ->label('Enviar'),

            $this->getCancelFormAction(),
        ];
    }

}
