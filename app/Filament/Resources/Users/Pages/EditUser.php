<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Actions\DeleteAction;
use App\Models\User;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Exceptions\Halt;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    /** The site must always keep at least one administrator. */
    protected function beforeSave(): void
    {
        $demoting = $this->record->isAdmin() && ($this->data['role'] ?? 'admin') !== User::ROLE_ADMIN;

        if ($demoting && User::where('role', User::ROLE_ADMIN)->count() <= 1) {
            Notification::make()->danger()->title('Cannot change this role')
                ->body('This is the only administrator. Make another person an administrator first.')->send();

            throw new Halt();
        }
    }
}
