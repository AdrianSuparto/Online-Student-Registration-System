<?php

namespace App\Policies;

use App\Models\Pengumuman;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PengumumanPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function view(User $user, Pengumuman $pengumuman): bool
    {
        // Jika status published, semua bisa melihat
        if ($pengumuman->status === 'published') {
            return true;
        }

        // Jika draft, hanya admin yang bisa melihat
        return $user->role === 'admin';
    }

    public function viewAny(User $user): bool
    {
        // Semua user bisa melihat daftar pengumuman
        return true;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->role == 'admin';
    }

    public function lihatStatus(User $user): bool
    {
        return $user->role === 'admin';
    }
    public function lihatPembuat(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Pengumuman $pengumuman): bool
    {
        return $user->role == 'admin';
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Pengumuman $pengumuman): bool
    {
        return $user->role == 'admin';
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Pengumuman $pengumuman): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Pengumuman $pengumuman): bool
    {
        return false;
    }
}
