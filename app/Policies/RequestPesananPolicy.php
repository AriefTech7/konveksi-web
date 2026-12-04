<?php

namespace App\Policies;

use App\Models\RequestPesanan;
use App\Models\User;
use Filament\Facades\Filament;

class RequestPesananPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->canAccessPanel(Filament::getPanel('admin'));
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, RequestPesanan $requestPesanan): bool
    {
        return $this->viewAny($user);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, RequestPesanan $requestPesanan): bool
    {
        return $this->viewAny($user);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, RequestPesanan $requestPesanan): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, RequestPesanan $requestPesanan): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, RequestPesanan $requestPesanan): bool
    {
        return false;
    }
}
