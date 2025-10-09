<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Resources\Pages\CreateRecord;
use App\Models\User;
use Filament\Notifications\Notification;
use App\service\UserService;
use App\Models\HistorialReferido;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected $usuarioReferente = null;

    protected function mutateFormDataBeforeCreate(array $data): array
    {

        if (!empty($data['codigo_referido'])) {
            $this->usuarioReferente = User::where('codigo_referido', $data['codigo_referido'])->first();

            if (!$this->usuarioReferente) {
                Notification::make()
                    ->title('Código de referido inválido')
                    ->warning()
                    ->send();
                   
                 $this->halt();
            } else {
                $this->usuarioReferente->increment('numero_referido');
            }
        }

        $data['codigo_referido'] = UserService::generarCodigoUnico();
        $data['numero_referido'] = 0;
        $data['rol'] = 'cliente';

        $data['medical']  = in_array('medical', $data['opciones'] ?? []) ? true : false;
        $data['migracion'] = in_array('migracion', $data['opciones'] ?? []) ? true : false;
        
        unset($data['opciones']);
        return $data;
    }

    protected function afterCreate(): void
    {
        if ($this->usuarioReferente) {
            HistorialReferido::create([
                'usuario_id_verificado' => $this->usuarioReferente->id,
                'codigo' => $this->usuarioReferente->codigo_referido,
                'usuario_id_referido' => $this->record->id,
            ]);
        }
    }


}
