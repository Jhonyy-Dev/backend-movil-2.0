<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nombre')
                    ->required(),
                TextInput::make('email')
                    ->label('Email ')
                    ->unique()
                    ->email()
                    ->required(),
                TextInput::make('password')
                    ->label('Contraseña')
                    ->password()
                    ->visibleOn('create')
                    ->required(),
                DatePicker::make('fecha_nacimiento')
                    ->label('Fecha de nacimiento'),
                TextInput::make('telefono')
                    ->label('Telefono')
                    ->tel(),
                TextInput::make('codigo_referido')
                    ->visibleOn('create')
                    ->label('Codigo de referido'),
                TextInput::make('direccion')
                    ->label('Direccion'),
            ]);
    }
}
