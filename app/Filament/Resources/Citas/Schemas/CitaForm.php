<?php

namespace App\Filament\Resources\Citas\Schemas;

use App\Models\Categoria;
use App\Models\User;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use App\Filament\Resources\Categorias\Schemas\CategoriaForm;

class CitaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('usuario_id')
                    ->label('Usuario')
                    ->required()
                    ->options(
                        User::all()->mapWithKeys(function($user) {
                            return [$user->id => $user->name . ' (' . $user->email . ')'];
                        })
                    ),

                Select::make('categoria_id')
                    ->label('Categoria')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->live()
                    ->options(fn () => Categoria::pluck('nombre', 'id')->toArray())
                    ->createOptionForm(
                        CategoriaForm::schema()
                    )
                    ->createOptionUsing(function (array $data): int {
                        $categoria = Categoria::create($data);
                        return $categoria->id;
                    }),

                DatePicker::make('fecha_cita')
                    ->default(today())
                    ->required(),

                Select::make('hora_cita')
                ->label('Hora de la cita')
                ->required()
                ->default('08:00 AM')
                ->options(function () {
                    $horas = [];
                    $inicio = strtotime('08:00');
                    $fin = strtotime('18:00');
            
                    while ($inicio <= $fin) {
                        $horas[date('H:i', $inicio)] = date('g:i A', $inicio);
                        $inicio = strtotime('+30 minutes', $inicio);
                    }
            
                    return $horas;
                })
                ->formatStateUsing(fn($state) => $state ? date('H:i', strtotime($state)) : null)
                ->dehydrateStateUsing(fn($state) => $state ? date('g:i A', strtotime($state)) : null),
                
                
                Textarea::make('asunto')
                    ->maxLength(255),

                TextInput::make('sede')
                    ->maxLength(50),

                Select::make('estado')
                    ->label('Estado')
                    ->required()
                    ->default('Pendiente')
                    ->options([
                        'Pendiente' => 'Pendiente',
                        'Confirmada' => 'Confirmada',
                        'Completada' => 'Completada',
                        'Cancelada' => 'Cancelada',
                    ]),

                Textarea::make('nota')
                    ->maxLength(255),


            ]);
    }
}
