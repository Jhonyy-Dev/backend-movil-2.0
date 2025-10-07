<?php

namespace App\Filament\Resources\PortadaEditables\Pages;

use App\Filament\Resources\PortadaEditables\PortadaEditableResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPortadaEditables extends ListRecords
{
    protected static string $resource = PortadaEditableResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
