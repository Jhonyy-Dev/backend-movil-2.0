<?php

namespace App\Filament\Resources\PortadaEditables\Pages;

use App\Filament\Resources\PortadaEditables\PortadaEditableResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPortadaEditable extends EditRecord
{
    protected static string $resource = PortadaEditableResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
