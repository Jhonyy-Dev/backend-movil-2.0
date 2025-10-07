<?php

namespace App\Filament\Resources\NotificacionProgramadas\Pages;

use App\Filament\Resources\NotificacionProgramadas\NotificacionProgramadaResource;
use Filament\Resources\Pages\CreateRecord;

class CreateNotificacionProgramada extends CreateRecord
{
    protected static string $resource = NotificacionProgramadaResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
      
        dd($data); //aca se ve los  datoos enviados 
        return $data;
    }

    protected function afterCreate(): void
    {
     
        //aca serai despues de que se haya creado los datos 

    }

}
