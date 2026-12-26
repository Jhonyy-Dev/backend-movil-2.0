<?php

namespace App\Filament\Resources\PolizaCoberturas\Schemas;

use App\Models\User;
use Illuminate\Support\Str;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class PolizaCoberturaForm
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
                    ->directory(fn () => 'documentos_poliza_coberturas/' . Str::random(20)) // evita que dos archivos con el mismo nombre se pisen
                    ->visibility('public')
                    ->preserveFilenames()
                    ->required(),

                Textarea::make('descripcion')
                    ->rows(3)
                    ->maxLength(255)
                    ->columnSpanFull(),
            ]);
    }
}
