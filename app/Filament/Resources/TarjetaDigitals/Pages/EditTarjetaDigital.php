<?php

namespace App\Filament\Resources\TarjetaDigitals\Pages;

use App\Filament\Resources\TarjetaDigitals\TarjetaDigitalResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTarjetaDigital extends EditRecord
{
    protected static string $resource = TarjetaDigitalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
