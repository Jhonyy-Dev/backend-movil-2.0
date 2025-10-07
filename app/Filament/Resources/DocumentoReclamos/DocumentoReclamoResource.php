<?php

namespace App\Filament\Resources\DocumentoReclamos;

use App\Filament\Resources\DocumentoReclamos\Pages\CreateDocumentoReclamo;
use App\Filament\Resources\DocumentoReclamos\Pages\EditDocumentoReclamo;
use App\Filament\Resources\DocumentoReclamos\Pages\ListDocumentoReclamos;
use App\Filament\Resources\DocumentoReclamos\Schemas\DocumentoReclamoForm;
use App\Filament\Resources\DocumentoReclamos\Tables\DocumentoReclamosTable;
use App\Models\DocumentoReclamo;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DocumentoReclamoResource extends Resource
{
    protected static ?string $model = DocumentoReclamo::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'DocumentoReclamo';

    public static function form(Schema $schema): Schema
    {
        return DocumentoReclamoForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DocumentoReclamosTable::configure($table);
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
            'index' => ListDocumentoReclamos::route('/'),
            'create' => CreateDocumentoReclamo::route('/create'),
            'edit' => EditDocumentoReclamo::route('/{record}/edit'),
        ];
    }
}
