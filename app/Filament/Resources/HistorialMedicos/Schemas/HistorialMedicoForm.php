<?php

namespace App\Filament\Resources\HistorialMedicos\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;

class HistorialMedicoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('usuario_id')
                ->label('Usuario')
                ->options(User::all()->pluck('name', 'id'))
                ->required(),
                
                FileUpload::make('documento')
                    ->label('documento')
                    ->disk('public')
                    ->directory('historial_medico')
                    ->visibility('public')
                    ->preserveFilenames()
                    ->required(),

                Textarea::make('descripcion')
                    ->maxLength(255)
                    ->columnSpanFull(),
            ]);
    }
}
