<?php

namespace App\Filament\Concerns;

use Illuminate\Database\Eloquent\Model;

/** Everyone in the panel can view; only admins can create, edit or delete. */
trait AdminOnlyMutations
{
    public static function canCreate(): bool
    {
        return hcIsAdmin();
    }

    public static function canEdit(Model $record): bool
    {
        return hcIsAdmin();
    }

    public static function canDelete(Model $record): bool
    {
        return hcIsAdmin();
    }

    public static function canDeleteAny(): bool
    {
        return hcIsAdmin();
    }

    public static function canForceDelete(Model $record): bool
    {
        return hcIsAdmin();
    }

    public static function canRestore(Model $record): bool
    {
        return hcIsAdmin();
    }

    public static function canReorder(): bool
    {
        return hcIsAdmin();
    }
}
