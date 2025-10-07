<?php

namespace App\Filament\Resources\TarjetaDigitals;

use App\Filament\Resources\TarjetaDigitals\Pages\CreateTarjetaDigital;
use App\Filament\Resources\TarjetaDigitals\Pages\EditTarjetaDigital;
use App\Filament\Resources\TarjetaDigitals\Pages\ListTarjetaDigitals;
use App\Filament\Resources\TarjetaDigitals\Schemas\TarjetaDigitalForm;
use App\Filament\Resources\TarjetaDigitals\Tables\TarjetaDigitalsTable;
use App\Models\TarjetaDigital;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TarjetaDigitalResource extends Resource
{
    protected static ?string $model = TarjetaDigital::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'TarjetaDigital';

    public static function form(Schema $schema): Schema
    {
        return TarjetaDigitalForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TarjetaDigitalsTable::configure($table);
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
            'index' => ListTarjetaDigitals::route('/'),
            'create' => CreateTarjetaDigital::route('/create'),
            'edit' => EditTarjetaDigital::route('/{record}/edit'),
        ];
    }
}
