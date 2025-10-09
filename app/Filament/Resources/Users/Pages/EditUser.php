<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Resources\Pages\EditRecord;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;


    protected function mutateFormDataBeforeFill(array $data): array
    {
        $record = $this->getRecord();
        
        $data['opciones'] = [];
        if ($record->medical == true) {
            $data['opciones'][] = 'medical';
        }
        if ($record->migracion == true) {
            $data['opciones'][] = 'migracion';
        }

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
      
        $data['medical']  = in_array('medical', $data['opciones'] ?? []) ? true : false;
        $data['migracion'] = in_array('migracion', $data['opciones'] ?? []) ? true : false;
        
        unset($data['opciones']);
        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [
            
        ];
    }
}
