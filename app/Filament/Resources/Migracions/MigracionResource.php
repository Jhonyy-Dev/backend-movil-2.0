<?php

namespace App\Filament\Resources\Migracions;

use App\Filament\Resources\Migracions\Pages\CreateMigracion;
use App\Filament\Resources\Migracions\Pages\EditMigracion;
use App\Filament\Resources\Migracions\Pages\ListMigracions;
use App\Filament\Resources\Migracions\Schemas\MigracionForm;
use App\Filament\Resources\Migracions\Tables\MigracionsTable;
use App\Models\Migracion;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MigracionResource extends Resource
{
    protected static ?string $model = Migracion::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Migracion';

    public static function form(Schema $schema): Schema
    {
        return MigracionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MigracionsTable::configure($table);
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
            'index' => ListMigracions::route('/'),
            'create' => CreateMigracion::route('/create'),
            'edit' => EditMigracion::route('/{record}/edit'),
        ];
    }
}
