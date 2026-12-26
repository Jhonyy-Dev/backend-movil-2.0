<?php

namespace App\Filament\Resources\Users\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Actions\Action;
use App\Models\User;
use App\Service\CuentaService;
use Filament\Notifications\Notification;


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
                    ->label('Email address')
                    ->searchable(),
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

                // Para quien pide borrar su cuenta y no recuerda la contraseña (ver /eliminar-cuenta)
                Action::make('eliminarCuenta')
                ->label('Eliminar cuenta')
                ->icon('heroicon-o-trash')
                ->color('danger')
                ->requiresConfirmation()
                ->modalHeading(fn (?User $record) => 'Eliminar la cuenta de ' . $record?->name)
                ->modalDescription(fn (?User $record) => "Se borrarán para siempre {$record?->email} y todos sus datos: citas, documentos, historial médico, pólizas e identificaciones. No se puede deshacer.")
                ->modalSubmitActionLabel('Eliminar para siempre')
                ->action(function (?User $record) {
                    if (! $record) {
                        Notification::make()->title('Esa cuenta ya no existe')->warning()->send();

                        return;
                    }

                    CuentaService::eliminar($record);
                    Notification::make()->title('Cuenta eliminada')->success()->send();
                }),

            ])
            ->toolbarActions([

            ]);
    }
}
