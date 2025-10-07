<?php

namespace App\Filament\Resources\Users\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Actions\Action;
use App\Models\User;


class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
             ->modifyQueryUsing(fn ($query) => $query->where('rol', 'cliente'))
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Email address'),
                TextColumn::make('telefono'),

                TextColumn::make('codigo_referido'),

                TextColumn::make('numero_referido'),

                TextColumn::make('fecha_nacimiento')
                    ->date(),

                TextColumn::make('direccion'),

            ])
            ->defaultSort('id', 'desc')
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),

                Action::make('referidos')
                ->label('Ver Referidos')
                ->icon('heroicon-o-users')
                ->modalHeading('Información de Referidos')
                ->modalSubmitAction(false)
                ->modalContent(function ( $record) {
                    $referidos = $record->referidos; 
                    return view('user.referidos-modal', [
                        'usuario' => $record,
                        'referidos' => $referidos,
                    ]);
                })
                ->modalWidth('2xl'),

            ])
            ->toolbarActions([

            ]);
    }
}
