<?php

namespace App\Observers;

use App\Models\Rak;
use App\Models\ActivityLog;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class RakObserver
{
    /**
     * Handle the Rak "created" event.
     */
    public function created(Rak $rak): void
    {
        ActivityLog::create([
            'user_name'   => Auth::user()?->username ?? 'Guest',
            'action'      => 'create',
            'model'       => 'Rak',
            'model_id'    => $rak->id,
            'new_data'    => $rak->toArray(),
            'description' => "Rak baru dibuat: {$rak->nama_rak}",
        ]);
    }

    /**
     * Handle the Rak "updated" event.
     */
    public function updated(Rak $rak): void
    {
        ActivityLog::create([
            'user_name'   => Auth::user()?->username ?? 'Guest',
            'action'      => 'update',
            'model'       => 'Rak',
            'model_id'    => $rak->id,
            'new_data'    => $rak->toArray(),
            'description' => "Rak diubah: {$rak->nama_rak}",
        ]);
    }

    /**
     * Handle the Rak "deleted" event.
     */
    public function deleted(Rak $rak): void
    {
        ActivityLog::create([
            'user_name'   => Auth::user()?->username ?? 'Guest',
            'action'      => 'delete',
            'model'       => 'Rak',
            'model_id'    => $rak->id,
            'new_data'    => $rak->toArray(),
            'description' => "Rak dihapus: {$rak->nama_rak}",
        ]);
    }

    /**
     * Handle the Rak "restored" event.
     */
    public function restored(Rak $rak): void
    {
        ActivityLog::create([
            'user_name'   => Auth::user()?->username ?? 'Guest',
            'action'      => 'restore',
            'model'       => 'Rak',
            'model_id'    => $rak->id,
            'new_data'    => $rak->toArray(),
            'description' => "Rak direstore: {$rak->nama_rak}",
        ]);
    }

    /**
     * Handle the Rak "force deleted" event.
     */
    public function forceDeleted(Rak $rak): void
    {
        //
    }

    public function saving(Rak $rak): void
    {
        $rak->nama_rak = Str::title(
            strtolower($rak->nama_rak)
        );

        $rak->lokasi = Str::title(
            strtolower($rak->lokasi)
        );
    }
}
