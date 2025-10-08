<?php

namespace App\Filament\Resources\NotificacionProgramadas\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use App\Models\User;
use Filament\Forms\Components\Actions;
use Filament\Actions\Action;
use Filament\Forms\Get;
use Filament\Forms\Set;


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
                    ->required()
                    ->suffixAction(
                        Action::make('help')
                            ->icon('heroicon-o-user-group')
                            ->tooltip('Agregar todos los usuarios')
                            ->color('primary')
                            ->action(function ($get, $set) {
                                $todos_usuarios = User::where('rol', '!=', 'admin')->pluck('id')->toArray();
                                $set('usuarios', $todos_usuarios);
                            })
                    ),

                TextInput::make('titulo')
                    ->required(),
                Textarea::make('mensaje')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),
                Select::make('tipo')
                    ->options(['medico' => 'Medico', 'migratorio' => 'Migratorio'])
                    ->required(),
               
            ]);
    }
}
