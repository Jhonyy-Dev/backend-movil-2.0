<?php

namespace App\Filament\Resources\PortadaEditables;

use App\Filament\Resources\PortadaEditables\Pages\CreatePortadaEditable;
use App\Filament\Resources\PortadaEditables\Pages\EditPortadaEditable;
use App\Filament\Resources\PortadaEditables\Pages\ListPortadaEditables;
use App\Filament\Resources\PortadaEditables\Schemas\PortadaEditableForm;
use App\Filament\Resources\PortadaEditables\Tables\PortadaEditablesTable;
use App\Models\PortadaEditable;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PortadaEditableResource extends Resource
{
    protected static ?string $model = PortadaEditable::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'PortadaEditable';

    public static function form(Schema $schema): Schema
    {
        return PortadaEditableForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PortadaEditablesTable::configure($table);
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
            'index' => ListPortadaEditables::route('/'),
            'create' => CreatePortadaEditable::route('/create'),
            'edit' => EditPortadaEditable::route('/{record}/edit'),
        ];
    }
}
