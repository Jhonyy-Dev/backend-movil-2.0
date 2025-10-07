<?php

namespace App\Filament\Resources\DocumentoReclamos\Pages;

use App\Filament\Resources\DocumentoReclamos\DocumentoReclamoResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditDocumentoReclamo extends EditRecord
{
    protected static string $resource = DocumentoReclamoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

}
