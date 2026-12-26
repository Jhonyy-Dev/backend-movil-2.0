<?php

namespace App\Filament\Resources\TarjetaDigitals\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;
use App\Models\User;
use Illuminate\Support\Str;

class TarjetaDigitalForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('usuario_id')
                ->label('Usuario')
                ->options(User::all()->pluck('name', 'id'))
                ->required(),
                
                FileUpload::make('imagen')
                    ->label('imagen')
                    ->disk('public')
                    ->directory(fn () => 'tarjeta_digital/' . Str::random(20)) // evita que dos archivos con el mismo nombre se pisen
                    ->visibility('public')
                    ->preserveFilenames()
                    ->image()
                    ->imageEditor()
                    ->required(),

            ]);
    }
}
