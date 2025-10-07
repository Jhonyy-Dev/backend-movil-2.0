<?php

namespace App\Filament\Resources\DocumentoReclamos\Pages;

use App\Filament\Resources\DocumentoReclamos\DocumentoReclamoResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDocumentoReclamos extends ListRecords
{
    protected static string $resource = DocumentoReclamoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
