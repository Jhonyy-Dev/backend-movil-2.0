<?php

namespace App\Filament\Resources\DocumentoReclamos\Schemas;

use App\Models\User;
use Illuminate\Support\Str;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class DocumentoReclamoForm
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
                    ->directory(fn () => 'documentos_reclamos/' . Str::random(20)) // evita que dos archivos con el mismo nombre se pisen
                    ->visibility('public')
                    ->preserveFilenames()
                    ->required()
                    ->acceptedFileTypes([
                        'application/msword',            
                        'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 
                        'image/jpeg',                     
                        'image/png',                      
                        'image/gif',                     
                        'image/webp',                   
                    ]),

                Select::make('estado')
                    ->options([
                        'pendiente' => 'Pendiente',
                        'confirmado' => 'Confirmado',
                        'cancelado' => 'Cancelado',
                    ])
                    ->required()
                    ->default('pendiente'),

            ]);
    }
}
