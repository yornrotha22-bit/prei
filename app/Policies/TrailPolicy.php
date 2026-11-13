<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Trail;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class TrailPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Trail');
    }

    public function view(AuthUser $authUser, Trail $trail): bool
    {
        return $authUser->can('View:Trail');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Trail');
    }

    public function update(AuthUser $authUser, Trail $trail): bool
    {
        return $authUser->can('Update:Trail');
    }

    public function delete(AuthUser $authUser, Trail $trail): bool
    {
        return $authUser->can('Delete:Trail');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Trail');
    }

    public function restore(AuthUser $authUser, Trail $trail): bool
    {
        return $authUser->can('Restore:Trail');
    }

    public function forceDelete(AuthUser $authUser, Trail $trail): bool
    {
        return $authUser->can('ForceDelete:Trail');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Trail');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Trail');
    }

    public function replicate(AuthUser $authUser, Trail $trail): bool
    {
        return $authUser->can('Replicate:Trail');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Trail');
    }
}
