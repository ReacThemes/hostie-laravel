<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/** Base policy: a user may do everything on a model if their role covers its "area". */
abstract class AreaPolicy
{
    protected string $area;

    public function viewAny(User $user): bool
    {
        return $user->canManage($this->area);
    }

    public function view(User $user, Model $model): bool
    {
        return $user->canManage($this->area);
    }

    public function create(User $user): bool
    {
        return $user->canManage($this->area);
    }

    public function update(User $user, Model $model): bool
    {
        return $user->canManage($this->area);
    }

    public function delete(User $user, Model $model): bool
    {
        return $user->canManage($this->area);
    }

    public function deleteAny(User $user): bool
    {
        return $user->canManage($this->area);
    }
}
