<?php

namespace App\Filament\Resources\Citas\Pages;

use App\Filament\Resources\Citas\CitaResource;
use Filament\Resources\Pages\CreateRecord;
use App\Models\HistorialCita;

class CreateCita extends CreateRecord
{
    protected static string $resource = CitaResource::class;

    protected function afterCreate(): void
    {
        HistorialCita::create([
            'usuario_id' => $this->record->usuario_id,
            'cita_id' => $this->record->id,
        ]);
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
    
}
