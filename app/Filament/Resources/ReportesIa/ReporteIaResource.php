<?php

namespace App\Filament\Resources\ReportesIa;

use App\Filament\Resources\ReportesIa\Pages\ListReportesIa;
use App\Models\ReporteIa;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ReporteIaResource extends Resource
{
    protected static ?string $model = ReporteIa::class;

    protected static ?string $slug = 'reportes-ia';

    protected static ?string $modelLabel = 'reporte de la IA';

    protected static ?string $pluralModelLabel = 'reportes de la IA';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFlag;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')->label('Fecha')->dateTime('d/m/Y H:i')->sortable(),
                TextColumn::make('usuario.name')->label('Usuario')->searchable(),
                TextColumn::make('motivo')->label('Motivo')
                    ->formatStateUsing(fn (string $state) => ReporteIa::MOTIVOS[$state] ?? $state),
                TextColumn::make('respuesta')->label('Respuesta de la IA')->wrap(),
                TextColumn::make('comentario')->label('Comentario')->wrap(),
            ])
            ->recordActions([
                DeleteAction::make()->label('Borrar'),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ListReportesIa::route('/')];
    }
}
