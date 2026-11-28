<?php

namespace App\Filament\Resources\World\States;

use App\Filament\Resources\World\States\Pages\CreateState;
use App\Filament\Resources\World\States\Pages\EditState;
use App\Filament\Resources\World\States\Pages\ListStates;
use App\Filament\Resources\World\States\Pages\ViewState;
use App\Filament\Resources\World\States\RelationManagers\CitiesRelationManager;
use App\Filament\Resources\World\States\Schemas\StateForm;
use App\Filament\Resources\World\States\Schemas\StateInfolist;
use App\Filament\Resources\World\States\Tables\StatesTable;
use App\Models\Scopes\ActiveScope;
use App\Models\World\State;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class StateResource extends Resource
{
    protected static ?string $model = State::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::GlobeAsiaAustralia;
    protected static bool $shouldRegisterNavigation = false;
    protected static ?string $slug = 'world/countries/states';

    public static function form(Schema $schema): Schema
    {
        return StateForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return StateInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StatesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            CitiesRelationManager::class
        ];
    }
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->withoutGlobalScopes([
            'ActiveStatusScope'
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListStates::route('/'),
            'view' => ViewState::route('/{record}'),
            'edit' => EditState::route('/{record}/edit'),
        ];
    }
}
