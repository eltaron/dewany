<?php

namespace Modules\Meetings\Filament\Resources\UserResource\Pages;

use Modules\Meetings\Filament\Resources\UserResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected function afterCreate(): void
    {
        UserResource::syncAssignableRoles($this->getRecord(), $this->data['meeting_roles'] ?? []);
    }
}
