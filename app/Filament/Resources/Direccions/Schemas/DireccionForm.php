<?php

namespace App\Filament\Resources\Direccions\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class DireccionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nombre')
                    ->required(),
            ]);
    }
}
