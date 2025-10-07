<?php

namespace App\Filament\Resources\PortadaEditables\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;
use App\Models\User;
use Filament\Forms\Components\FileUpload;

class PortadaEditableForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                
                FileUpload::make('imagen')
                    ->label('imagen')
                    ->disk('public')
                    ->directory('portada_editable')
                    ->visibility('public')
                    ->preserveFilenames()
                    ->image()
                    ->imageEditor()
                    ->required(),

                TextInput::make('descripcion'),
                TextInput::make('enlace'),
               
            ]);
    }
}
