<?php

namespace App\Filament\Resources\TarjetaDigitals\Pages;

use App\Filament\Resources\TarjetaDigitals\TarjetaDigitalResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTarjetaDigitals extends ListRecords
{
    protected static string $resource = TarjetaDigitalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
