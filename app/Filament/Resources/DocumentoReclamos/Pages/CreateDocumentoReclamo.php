<?php

namespace App\Filament\Resources\DocumentoReclamos\Pages;

use App\Filament\Resources\DocumentoReclamos\DocumentoReclamoResource;
use Filament\Resources\Pages\CreateRecord;

class CreateDocumentoReclamo extends CreateRecord
{
    protected static string $resource = DocumentoReclamoResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
    
}
