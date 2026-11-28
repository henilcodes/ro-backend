<?php

namespace App\Filament\Resources\World\Countries;

use App\Filament\Resources\World\Countries\Pages\CreateCountry;
use App\Filament\Resources\World\Countries\Pages\EditCountry;
use App\Filament\Resources\World\Countries\Pages\ListCountries;
use App\Filament\Resources\World\Countries\Pages\ViewCountry;
use App\Filament\Resources\World\Countries\RelationManagers\StatesRelationManager;
use App\Filament\Resources\World\Countries\Schemas\CountryForm;
use App\Filament\Resources\World\Countries\Schemas\CountryInfolist;
use App\Filament\Resources\World\Countries\Tables\CountriesTable;
use App\Models\Scopes\ActiveScope;
use App\Models\World\Country;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class CountryResource extends Resource
{
    protected static ?string $model = Country::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::GlobeAlt;

    protected static string|UnitEnum|null $navigationGroup = 'Administration';
    protected static bool $shouldRegisterNavigation = false;
    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return CountryForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CountryInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CountriesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            StatesRelationManager::class,
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->withoutGlobalScopes(['ActiveStatusScope']);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCountries::route('/'),
            'create' => CreateCountry::route('/create'),
            'view' => ViewCountry::route('/{record}'),
            'edit' => EditCountry::route('/{record}/edit'),
        ];
    }
}
