<?php

namespace App\Filament\Resources\NotificacionProgramadas\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use App\Models\User;

class NotificacionProgramadaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('usuarios')
                    ->label('Usuarios')
                    ->multiple()
                    ->relationship('usuarios', 'name')
                    ->preload()
                    ->searchable()
                    ->required(),

                TextInput::make('titulo')
                    ->required(),
                Textarea::make('mensaje')
                    ->required()
                    ->columnSpanFull(),
                Select::make('tipo')
                    ->options(['medico' => 'Medico', 'migratorio' => 'Migratorio'])
                    ->required(),
               
            ]);
    }
}
