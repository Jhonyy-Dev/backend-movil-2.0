<?php

namespace App\Filament\Resources\Documentos\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;
use App\Models\User;
use Filament\Forms\Components\FileUpload;

class DocumentoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('usuario_id')
                    ->label('Usuario')
                    ->options(User::all()->pluck('name', 'id'))
                    ->required(),

                FileUpload::make('nombre_documentos')
                    ->label('documento')
                    ->disk('public')
                    ->directory('documentos')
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

                Textarea::make('descripcion'),

            ]);
    }
}
