<?php

namespace App\Filament\Resources\PolizaCoberturas\Pages;

use App\Filament\Resources\PolizaCoberturas\PolizaCoberturaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPolizaCoberturas extends ListRecords
{
    protected static string $resource = PolizaCoberturaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
