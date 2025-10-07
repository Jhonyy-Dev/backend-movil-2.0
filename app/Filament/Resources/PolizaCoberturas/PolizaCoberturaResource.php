<?php

namespace App\Filament\Resources\PolizaCoberturas;

use App\Filament\Resources\PolizaCoberturas\Pages\CreatePolizaCobertura;
use App\Filament\Resources\PolizaCoberturas\Pages\EditPolizaCobertura;
use App\Filament\Resources\PolizaCoberturas\Pages\ListPolizaCoberturas;
use App\Filament\Resources\PolizaCoberturas\Schemas\PolizaCoberturaForm;
use App\Filament\Resources\PolizaCoberturas\Tables\PolizaCoberturasTable;
use App\Models\PolizaCobertura;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PolizaCoberturaResource extends Resource
{
    protected static ?string $model = PolizaCobertura::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'PolizaCobertura';

    public static function form(Schema $schema): Schema
    {
        return PolizaCoberturaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PolizaCoberturasTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPolizaCoberturas::route('/'),
            'create' => CreatePolizaCobertura::route('/create'),
            'edit' => EditPolizaCobertura::route('/{record}/edit'),
        ];
    }
}
