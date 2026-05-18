<?php

namespace App\Filament\Resources\Residentials;

use App\Filament\Resources\Residentials\Pages\CreateResidential;
use App\Filament\Resources\Residentials\Pages\EditResidential;
use App\Filament\Resources\Residentials\Pages\ListResidentials;
use App\Filament\Resources\Residentials\Schemas\ResidentialForm;
use App\Filament\Resources\Residentials\Tables\ResidentialsTable;
use App\Models\Residentials;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ResidentialResource extends Resource
{
    protected static ?string $model = Residentials::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Residential';

    public static function getNavigationGroup(): ?string
    {
        return 'Manajemen Properti';
    }
    public static function getNavigationSort(): int
    {
        return 1;
    }

    public static function form(Schema $schema): Schema
    {
        return ResidentialForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ResidentialsTable::configure($table);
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
            'index' => ListResidentials::route('/'),
            'create' => CreateResidential::route('/create'),
            'edit' => EditResidential::route('/{record}/edit'),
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
