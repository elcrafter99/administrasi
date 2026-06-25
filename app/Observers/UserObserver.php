<?php

namespace App\Observers;

use App\Models\User;
use App\Models\Admin;

class UserObserver
{
    // Terpanggil saat User dibuat
    public function created(User $user): void
    {
        Admin::create([
            'name'     => $user->name,
            'email'    => $user->email,
            'password' => $user->password, 
        ]);
    }

    // Terpanggil saat User diupdate
    public function updated(User $user): void
    {
        $admin = Admin::where('email', $user->getOriginal('email'))->first();
        if ($admin) {
            $admin->update([
                'name'  => $user->name,
                'email' => $user->email,
            ]);
        }
    }

    // Terpanggil saat User dihapus
    public function deleted(User $user): void
    {
        Admin::where('email', $user->email)->delete();
    }

    /**
     * Handle the User "restored" event.
     */
    public function restored(User $user): void
    {
        //
    }

    /**
     * Handle the User "force deleted" event.
     */
    public function forceDeleted(User $user): void
    {
        //
    }
}
