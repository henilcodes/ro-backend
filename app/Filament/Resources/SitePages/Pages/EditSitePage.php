<?php

namespace App\Filament\Resources\SitePages\Pages;

use App\Filament\Resources\SitePages\SitePageResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSitePage extends EditRecord
{
    protected static string $resource = SitePageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('preview')->color('gray')->icon('heroicon-m-arrow-top-right-on-square')
                ->url(fn () => rtrim((string) config('app.frontend_url'), '/') . $this->getRecord()->path(), shouldOpenInNewTab: true),
            DeleteAction::make(),
        ];
    }

    /** Show the sections editor directly under the page form. */
    public function hasCombinedRelationManagerTabsWithContent(): bool
    {
        return false;
    }
}
