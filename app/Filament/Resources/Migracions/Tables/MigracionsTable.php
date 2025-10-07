<?php

namespace App\Filament\Resources\Migracions\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MigracionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('usuario.name')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('fecha_audiencia')
                    ->date()
                    ->sortable(),

                    TextColumn::make('fecha_envio_asilo')
                    ->label('Asilo')
                    ->html() // permite usar etiquetas HTML
                    ->formatStateUsing(function ($state, $record) {
                        return '
                            <div>
                                <span style="color: green;">&#9679;</span> <strong>' . e($record->estado_asilo) . '</strong><br>
                                <span>Cumple año: ' . ($record->fecha_cumple_asilo ?? '-') . '</span><br>
                                <span>Días para solicitar: ' . ($record->dias_recordatorios ?? '-') . '</span>
                            </div>
                        ';
                    }),
                
                

                TextColumn::make('fecha_permiso_trabajo')
                    ->date()
                    ->sortable(),

                TextColumn::make('estado_caso'),

            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
