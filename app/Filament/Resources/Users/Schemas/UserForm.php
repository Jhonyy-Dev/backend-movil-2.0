<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rule;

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
                    ->label('Email')
                    ->unique()
                    ->email()
                    ->required(),
                TextInput::make('password')
                    ->label('Contraseña')
                    ->password()
                    ->minLength(8)
                    ->required(fn (string $operation) => $operation === 'create')
                    ->dehydrated(fn (?string $state) => filled($state))
                    ->helperText(fn (string $operation) => $operation === 'edit' ? 'Déjala vacía para no cambiarla.' : null),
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


                CheckboxList::make('opciones')
                    ->label('login para')
                    ->options([
                        'medical' => 'Medical',
                        'migracion' => 'Migracion',
                    ])
                    ->required()
                    ->rules(['required', 'min:1']),
                

          ]);
           
    }
}
