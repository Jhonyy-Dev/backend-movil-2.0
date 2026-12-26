<?php

namespace App\Filament\Resources\DocumentoReclamos\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;

class DocumentoReclamosTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('usuario.name')
                    ->sortable(),
                TextColumn::make('estado'),
              
            ])
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('ver')
                ->modalSubmitAction(false)
                ->label('Ver Documento')
                ->icon('heroicon-o-eye')
                ->modalHeading('Vista previa del Documento')
                ->modalContent(function ($record) {
                    $url = e(Storage::url($record->documento)); // el nombre lo elige el cliente
                    return new HtmlString("
                        <div style='width:100%; height:80vh;'>
                            <iframe src='{$url}' style='width:100%; height:100%;' frameborder='0'></iframe>
                        </div>
                    ");
                })
                ->modalWidth('7xl'),

                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
