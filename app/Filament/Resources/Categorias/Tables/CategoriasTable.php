<?php

namespace App\Filament\Resources\Categorias\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Columns\ImageColumn;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Categoria;

class CategoriasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function (Builder $query) {
                $primera_categoria = Categoria::query()->orderBy('id')->value('id');
                if ($primera_categoria) {
                    $query->where('id', '!=', $primera_categoria);
                }
            })
            ->columns([
                TextColumn::make('nombre')
                    ->searchable(),
                ImageColumn::make('imagen')
                    ->disk('public')
                    ->visibility('public')
                    ->circular(),
              
            ])
            ->defaultSort('id', 'desc')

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
