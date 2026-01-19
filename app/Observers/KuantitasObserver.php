<?php

namespace App\Observers;

use App\Models\Kuantitas;
use App\Models\ActivityLog;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class KuantitasObserver
{
    /**
     * Handle the Kuantitas "created" event.
     */
    public function created(Kuantitas $kuantitas): void
    {
        ActivityLog::create([
            'user_name'   => Auth::user()?->username ?? 'Guest',
            'action'      => 'create',
            'model'       => 'Kuantitas',
            'model_id'    => $kuantitas->id,
            'new_data'    => $kuantitas->toArray(),
            'description' => "Kuantitas baru dibuat: {$kuantitas->nama_kuantitas}",
        ]);
    }

    /**
     * Handle the Kuantitas "updated" event.
     */
    public function updated(Kuantitas $kuantitas): void
    {
        ActivityLog::create([
            'user_name'   => Auth::user()?->username ?? 'Guest',
            'action'      => 'update',
            'model'       => 'Kuantitas',
            'model_id'    => $kuantitas->id,
            'new_data'    => $kuantitas->toArray(),
            'description' => "Kuantitas diubah: {$kuantitas->nama_kuantitas}",
        ]);
    }

    /**
     * Handle the Kuantitas "deleted" event.
     */
    public function deleted(Kuantitas $kuantitas): void
    {
        ActivityLog::create([
            'user_name'   => Auth::user()?->username ?? 'Guest',
            'action'      => 'delete',
            'model'       => 'Kuantitas',
            'model_id'    => $kuantitas->id,
            'new_data'    => $kuantitas->toArray(),
            'description' => "Kuantitas dihapus: {$kuantitas->nama_kuantitas}",
        ]);
    }

    /**
     * Handle the Kuantitas "restored" event.
     */
    public function restored(Kuantitas $kuantitas): void
    {
        ActivityLog::create([
            'user_name'   => Auth::user()?->username ?? 'Guest',
            'action'      => 'restore',
            'model'       => 'Kuantitas',
            'model_id'    => $kuantitas->id,
            'new_data'    => $kuantitas->toArray(),
            'description' => "Kuantitas direstore: {$kuantitas->nama_kuantitas}",
        ]);
    }

    /**
     * Handle the Kuantitas "force deleted" event.
     */
    public function forceDeleted(Kuantitas $kuantitas): void
    {
        //
    }

    public function saving(Kuantitas $kuantitas): void
    {
        $kuantitas->nama_kuantitas = Str::title(
            strtolower($kuantitas->nama_kuantitas)
        );
    }
}
