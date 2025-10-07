<?php

namespace App\Filament\Resources\Documentos\Pages;

use App\Filament\Resources\Documentos\DocumentoResource;
use Filament\Resources\Pages\CreateRecord;
use App\Service\DocumentoService;

class CreateDocumento extends CreateRecord
{
    protected static string $resource = DocumentoResource::class;

    protected function afterCreate(): void
    {
        $record = $this->record;
        $path = storage_path('app/public/'.$record->nombre_documentos);

        if (file_exists($path)) {
            $record->tipo = strtoupper(pathinfo($path, PATHINFO_EXTENSION));
            $bytes = filesize($path);
            $record->tamaño = DocumentoService::formatSizeUnits($bytes);

            $record->save();
        }
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
    
}
