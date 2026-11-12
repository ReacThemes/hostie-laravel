<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class UserPolicy extends AreaPolicy
{
    protected string $area = 'users';

    /** Nobody can delete themselves, and the last administrator can never be deleted. */
    public function delete(User $user, Model $model): bool
    {
        if (! $user->canManage('users') || $user->is($model)) {
            return false;
        }

        return ! ($model->isAdmin() && User::where('role', User::ROLE_ADMIN)->count() <= 1);
    }

    public function deleteAny(User $user): bool
    {
        return false; // bulk delete is disabled for team members
    }
}
