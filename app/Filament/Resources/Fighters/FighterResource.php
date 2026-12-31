<?php

namespace App\Filament\Resources\Fighters;

use App\Filament\Resources\Fighters\Pages\CreateFighter;
use App\Filament\Resources\Fighters\Pages\EditFighter;
use App\Filament\Resources\Fighters\Pages\ListFighters;
use App\Filament\Resources\Fighters\Schemas\FighterForm;
use App\Filament\Resources\Fighters\Tables\FightersTable;
use App\Models\Fighter;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class FighterResource extends Resource
{
    protected static ?string $model = Fighter::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return FighterForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FightersTable::configure($table);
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
            'index' => ListFighters::route('/'),
            'create' => CreateFighter::route('/create'),
            'edit' => EditFighter::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
