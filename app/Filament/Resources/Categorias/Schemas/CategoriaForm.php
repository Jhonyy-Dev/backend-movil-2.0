<?php

namespace App\Filament\Resources\Categorias\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Forms\Components\FileUpload;

class CategoriaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components(
               self::schema()
            );
    }

    public static function schema(): array
    {
        return [
            TextInput::make('nombre')
                ->label('Nombre')
                ->required()
                ->columnSpan('1'),
                
            FileUpload::make('imagen')
                ->label('Imagen')
                ->disk('public')
                ->directory('categorias')
                ->visibility('public')
                ->image()
                ->imageEditor()
                ->columnSpan('1'),

        ];
    }

}
