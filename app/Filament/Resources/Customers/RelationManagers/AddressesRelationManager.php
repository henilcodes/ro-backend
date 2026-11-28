<?php

namespace App\Filament\Resources\Customers\RelationManagers;

use Filament\Actions\AssociateAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DissociateAction;
use Filament\Actions\DissociateBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Width;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AddressesRelationManager extends RelationManager
{
    protected static string $relationship = 'addresses';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Recipient')
                    ->schema([
                        TextInput::make('title')->label('Title')->hint('Home, Office, etc')->required()->maxLength(255),
                        TextInput::make('receiver_name')
                            ->required()
                            ->maxLength(255)
                            ->default(fn(RelationManager $livewire) => $livewire->getOwnerRecord()?->name),
                        TextInput::make('receiver_phone')
                            ->tel()
                            ->required()
                            ->maxLength(255)
                            ->default(fn(RelationManager $livewire) => $livewire->getOwnerRecord()?->phone),
                        Textarea::make('remark')->maxLength(255)->columnSpanFull()->trim()->autosize()->helperText('Optional internal notes'),
                    ])
                    ->columns(2)->columnSpan(2),

                Section::make('Location')
                    ->schema([
                        Select::make('country_id')
                            ->label('Country')->default(101)
                            ->options(function () {
                                return \App\Models\World\Country::pluck('name', 'id');
                            })->searchable()->preload()->required()->reactive()->native(false)
                            ->afterStateUpdated(fn(callable $set) => [
                                $set('state_id', null),
                                $set('city_id', null),
                            ]),

                        Select::make('state_id')
                            ->label('State')
                            ->searchable()
                            ->required()
                            ->preload()
                            ->disabled(fn(callable $get) => blank($get('country_id')))
                            ->options(function (callable $get) {
                                $countryId = $get('country_id');

                                if (! $countryId) {
                                    return [];
                                }

                                return \App\Models\World\State::where('country_id', $countryId)->orderBy('name')
                                    ->pluck('name', 'id');
                            })
                            ->reactive()->default(4030)
                            ->afterStateUpdated(fn(callable $set) => $set('city_id', null))
                            ->native(false),

                        Select::make('city_id')
                            ->label('City')
                            ->searchable()
                            ->required()
                            ->preload()
                            ->disabled(fn(callable $get) => blank($get('state_id')))
                            ->options(function (callable $get) {
                                $stateId = $get('state_id');

                                if (! $stateId) {
                                    return [];
                                }

                                return \App\Models\World\City::where('state_id', $stateId)->orderBy('name')
                                    ->pluck('name', 'id');
                            })->afterStateHydrated(function (callable $set, $state) {
                                if (! $state) {
                                    return;
                                }

                                $city = \App\Models\World\City::with('state.country')->find($state);

                                if (! $city) {
                                    return;
                                }

                                // AUTO-SELECT parents on EDIT
                                $set('state_id', $city->state_id);
                                $set('country_id', $city->state->country_id);
                            })->native(false),
                        TextInput::make('postal_code')->label('Postal Code')->required(false)->numeric()->minValue(100000)->maxValue(999999),

                        Textarea::make('street')->maxLength(255)->columnSpanFull()->label('Full Address')->required()->trim()->autosize()->helperText('Street address, apartment, suite, unit, building, floor, etc.'),
                    ])->columns(2)->collapsible()->columnSpan(2),
            ])->columns(4);
    }

    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Recipient')->schema([
                    TextEntry::make('title')->label('Address Title'),
                    TextEntry::make('receiver_name')->label('Name'),
                    TextEntry::make('receiver_phone')->label('Phone'),
                    TextEntry::make('remark')->placeholder('-')->columnSpanFull(),
                ])->columns(3),

                Section::make('Location')->schema([
                    TextEntry::make('city.state.country.name')->label('Country')->placeholder('-'),
                    TextEntry::make('city.state.name')->label('State')->placeholder('-'),
                    TextEntry::make('city.name')->label('City')->placeholder('-'),
                    TextEntry::make('postal_code')->label('Postal Code')->placeholder('-'),
                    TextEntry::make('street')->placeholder('-')->columnSpanFull(),
                ])->columns(2),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->columns([
                TextColumn::make('title')->label('Address')->searchable()->sortable(),
                TextColumn::make('receiver_name')->label('Receiver')->searchable()->sortable(),
                TextColumn::make('receiver_phone')->label('Phone')->searchable()->toggleable(),
                TextColumn::make('city.name')->label('City')->searchable(),
                TextColumn::make('street')->limit(50)->searchable(),
                TextColumn::make('remark')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')->dateTime(hcGlobalDateTimeFormat())->sortable()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')->dateTime(hcGlobalDateTimeFormat())->sortable(),
            ])
            ->headerActions([
                CreateAction::make()->icon('heroicon-m-plus-circle')->modalWidth(Width::FiveExtraLarge),
            ])
            ->recordActions([
                ViewAction::make()->iconButton(),
                EditAction::make()->iconButton(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
