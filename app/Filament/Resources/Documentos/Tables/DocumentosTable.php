<?php

namespace App\Filament\Resources\Documentos\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Facades\Response;

class DocumentosTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('usuario.name')
                    ->sortable(),

                TextColumn::make('nombre_documentos')
                    ->label('Documento')
                    ->formatStateUsing(function ($state) {
                        return $state ? basename($state) : null;
                    }),

                TextColumn::make('tipo'),
                TextColumn::make('tamaño'),
                TextColumn::make('created_at')
                    ->dateTime(),

            ])
            ->filters([
                //
            ])
            ->recordActions([ 
                EditAction::make(),

                Action::make('ver')
                ->modalSubmitAction(false)
                ->label('Ver Documento')
                ->icon('heroicon-o-eye')
                ->modalHeading('Vista previa del Documento')
                ->modalContent(function ($record) {
                    $url = e(Storage::url($record->nombre_documentos)); // el nombre lo elige el cliente
                    return new HtmlString("
                        <div style='width:100%; height:80vh;'>
                            <iframe src='{$url}' style='width:100%; height:100%;' frameborder='0'></iframe>
                        </div>
                    ");
                })
                ->modalWidth('7xl'),

                Action::make('download')
                ->label('Descargar Documento')
                ->action(function ($record) {
                    return Storage::disk('public')->download($record->nombre_documentos);
                }),

            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
