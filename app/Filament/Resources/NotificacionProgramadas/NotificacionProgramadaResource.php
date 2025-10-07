<?php

namespace App\Filament\Resources\NotificacionProgramadas;

use App\Filament\Resources\NotificacionProgramadas\Pages\CreateNotificacionProgramada;
use App\Filament\Resources\NotificacionProgramadas\Pages\EditNotificacionProgramada;
use App\Filament\Resources\NotificacionProgramadas\Pages\ListNotificacionProgramadas;
use App\Filament\Resources\NotificacionProgramadas\Schemas\NotificacionProgramadaForm;
use App\Filament\Resources\NotificacionProgramadas\Tables\NotificacionProgramadasTable;
use App\Models\NotificacionProgramada;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class NotificacionProgramadaResource extends Resource
{
    protected static ?string $model = NotificacionProgramada::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'NotificacionProgramada';

    public static function form(Schema $schema): Schema
    {
        return NotificacionProgramadaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return NotificacionProgramadasTable::configure($table);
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
            'index' => CreateNotificacionProgramada::route('/'),
            // ListNotificacionProgramadas
            // 'create' => CreateNotificacionProgramada::route('/create'),
            // 'edit' => EditNotificacionProgramada::route('/{record}/edit'),
        ];
    }
}
