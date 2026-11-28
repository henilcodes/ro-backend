<?php

namespace App\Filament\Resources\World\States\Pages;

use App\Filament\Resources\World\Countries\CountryResource;
use App\Filament\Resources\World\States\StateResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditState extends EditRecord
{
    protected static string $resource = StateResource::class;

    public function getBreadcrumbs(): array
    {
        $record = $this->getRecord();

        return [
            CountryResource::getUrl('index') => 'Countries',
            CountryResource::getUrl('view', ['record' => $record->country_id]) => $record->country->name,
            StateResource::getUrl('view', ['record' => $record->id]) => $record->name,
            'Edit'
        ];
    }
}
