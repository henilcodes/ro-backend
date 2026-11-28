<?php

namespace App\Filament\Resources\World\States\Pages;

use App\Filament\Resources\World\States\StateResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListStates extends ListRecords
{
    protected static string $resource = StateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->icon('heroicon-m-plus-circle'),
        ];
    }
}
