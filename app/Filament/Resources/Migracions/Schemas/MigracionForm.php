<?php

namespace App\Filament\Resources\Migracions\Schemas;

use App\Models\User;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use App\Models\Direccion;

class MigracionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('usuario_id')
                    ->label('Usuario')
                    ->required()
                    ->options(
                        User::all()->mapWithKeys(function ($user) {
                            return [$user->id => $user->name.' ('.$user->email.')'];
                        })
                    ),
                DatePicker::make('fecha_audiencia')
                    ->required(),

                Select::make('estado_caso')
                    ->required()
                    ->options([
                        'Pendiente' => 'Pendiente',
                        'En proceso' => 'En proceso',
                        'Completada' => 'Completada',
                        'Urgente' => 'Urgente',
                    ]),

                DatePicker::make('fecha_envio_asilo')
                    ->required(),

                Select::make('estado_asilo')
                    ->required()
                    ->reactive()
                    ->options([
                        'Pendiente' => 'Pendiente',
                        'Sometido' => 'Sometido',
                    ]),

                DatePicker::make('fecha_cumple_asilo')
                    ->visible(function ($get) {
                        return $get('estado_asilo') === 'Sometido';
                    })
                    ->required(),

                DatePicker::make('fecha_permiso_trabajo')
                    ->required(),

                Textarea::make('nota'),

                TextInput::make('dias_recordatorios')
                    ->label('Días Para Solicitar Asilo')
                    ->numeric(),

                Select::make('direccion_id')
                    ->label('Dirección')
                    ->options( Direccion::all()->pluck('nombre', 'id')),

                TextInput::make('tracking')
                    ->label('Tracking'),

                TextInput::make('direccion_usial')
                    ->label('Dirección Usial'),

            ]);
    }
}
