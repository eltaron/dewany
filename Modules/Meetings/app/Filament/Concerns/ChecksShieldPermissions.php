<?php

namespace Modules\Meetings\Filament\Concerns;

use Illuminate\Database\Eloquent\Model;

/**
 * Gates a Meetings resource with the Shield permission names
 * ("view_any_{suffix}", "create_{suffix}", …).
 *
 * Needed for resources whose model lives outside the module (App\Models\User,
 * Spatie Role): Laravel cannot auto-discover their Meetings policies, and with
 * no policy Filament would allow everything. A global Gate::policy() on User is
 * avoided on purpose so the Archive user screens keep their own rules.
 */
trait ChecksShieldPermissions
{
    abstract protected static function shieldSuffix(): string;

    protected static function userCan(string $action): bool
    {
        return (bool) auth()->user()?->can($action . '_' . static::shieldSuffix());
    }

    public static function canViewAny(): bool
    {
        return static::userCan('view_any');
    }

    public static function canView(Model $record): bool
    {
        return static::userCan('view');
    }

    public static function canCreate(): bool
    {
        return static::userCan('create');
    }

    public static function canEdit(Model $record): bool
    {
        return static::userCan('update');
    }

    public static function canDelete(Model $record): bool
    {
        return static::userCan('delete');
    }

    public static function canDeleteAny(): bool
    {
        return static::userCan('delete_any');
    }
}
