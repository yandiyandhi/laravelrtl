<?php

namespace App\Services\Level;

use App\Models\Level;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class LevelService
{
    public function store(array $data): Level
    {
        return DB::transaction(function () use ($data) {
            $level = Level::withTrashed()->where('nama_level', $data['nama_level'])->first();

            // Jika ada dan soft delete maka restore
            if ($level && $level->trashed()) {
                $level->restore();
                return $level;
            }

            // Jika tidak ada buat baru
            return Level::create($data);
        });
    }

    public function update(Level $level, array $data): Level
    {
        return DB::transaction(function () use ($level, $data) {
            $level->update($data);
            return $level;
        });
    }

    public function delete(Level $level): void
    {
        DB::transaction(function () use ($level) {
            $level->delete();
        });
    }
}