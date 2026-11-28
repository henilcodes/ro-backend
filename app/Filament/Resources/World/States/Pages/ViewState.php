<?php

namespace App\Filament\Resources\World\States\Pages;

use App\Filament\Resources\World\Countries\CountryResource;
use App\Filament\Resources\World\States\StateResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewState extends ViewRecord
{
    protected static string $resource = StateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make()->icon('heroicon-m-pencil-square'),
        ];
    }
    public function getBreadcrumbs(): array
    {
        $record = $this->getRecord();

        return [
            CountryResource::getUrl('index') => 'Countries',
            CountryResource::getUrl('view', ['record' => $record->country_id]) => $record->country->name,
            StateResource::getUrl('view', ['record' => $record->id]) => $record->name,
            'View'
        ];
    }
}
