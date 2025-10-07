<?php

namespace App\Filament\Resources\PolizaCoberturas\Pages;

use App\Filament\Resources\PolizaCoberturas\PolizaCoberturaResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPolizaCobertura extends EditRecord
{
    protected static string $resource = PolizaCoberturaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
