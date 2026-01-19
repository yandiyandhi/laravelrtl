<?php

namespace App\Observers;

use App\Models\Level;
use App\Models\ActivityLog;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class LevelObserver
{
    /**
     * Handle the Level "created" event.
     */
    public function created(Level $level): void
    {
        ActivityLog::create([
            'user_name'   => Auth::user()?->username ?? 'Guest',
            'action'      => 'create',
            'model'       => 'Kuantitas',
            'model_id'    => $level->id,
            'new_data'    => $level->toArray(),
            'description' => "Level baru dibuat: {$level->nama_level}",
        ]);
    }

    /**
     * Handle the Level "updated" event.
     */
    public function updated(Level $level): void
    {
        ActivityLog::create([
            'user_name'   => Auth::user()?->username ?? 'Guest',
            'action'      => 'update',
            'model'       => 'Level',
            'model_id'    => $level->id,
            'new_data'    => $level->toArray(),
            'description' => "Level diubah: {$level->nama_level}",
        ]);
    }

    /**
     * Handle the Level "deleted" event.
     */
    public function deleted(Level $level): void
    {
        ActivityLog::create([
            'user_name'   => Auth::user()?->username ?? 'Guest',
            'action'      => 'delete',
            'model'       => 'Level',
            'model_id'    => $level->id,
            'new_data'    => $level->toArray(),
            'description' => "Level dihapus: {$level->nama_level}",
        ]);
    }

    /**
     * Handle the Level "restored" event.
     */
    public function restored(Level $level): void
    {
        //
    }

    /**
     * Handle the Level "force deleted" event.
     */
    public function forceDeleted(Level $level): void
    {
        ActivityLog::create([
            'user_name'   => Auth::user()?->username ?? 'Guest',
            'action'      => 'delete',
            'model'       => 'Level',
            'model_id'    => $level->id,
            'new_data'    => $level->toArray(),
            'description' => "Level direstore: {$level->nama_level}",
        ]);
    }

    public function saving(Level $level): void
    {
        $level->nama_level = Str::title(
            strtolower($level->nama_level)
        );
    }
}