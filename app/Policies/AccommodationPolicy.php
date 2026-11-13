<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Accommodation;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class AccommodationPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Accommodation');
    }

    public function view(AuthUser $authUser, Accommodation $accommodation): bool
    {
        return $authUser->can('View:Accommodation');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Accommodation');
    }

    public function update(AuthUser $authUser, Accommodation $accommodation): bool
    {
        return $authUser->can('Update:Accommodation');
    }

    public function delete(AuthUser $authUser, Accommodation $accommodation): bool
    {
        return $authUser->can('Delete:Accommodation');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Accommodation');
    }

    public function restore(AuthUser $authUser, Accommodation $accommodation): bool
    {
        return $authUser->can('Restore:Accommodation');
    }

    public function forceDelete(AuthUser $authUser, Accommodation $accommodation): bool
    {
        return $authUser->can('ForceDelete:Accommodation');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Accommodation');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Accommodation');
    }

    public function replicate(AuthUser $authUser, Accommodation $accommodation): bool
    {
        return $authUser->can('Replicate:Accommodation');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Accommodation');
    }
}
