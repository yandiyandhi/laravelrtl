<?php

namespace App\Services\Kuantitas;

use App\Models\Kuantitas;
use Illuminate\Support\Facades\DB;
use Exception;


class KuantitasService
{
    public function store(array $data): Kuantitas
    {
        return DB::transaction(function () use ($data) {
            $kuantitas = Kuantitas::withTrashed()->where('nama_kuantitas', $data['nama_kuantitas'])->first();

            // Jika ada dan soft delete maka restore
            if ($kuantitas && $kuantitas->trashed()) {
                $kuantitas->restore();
                return $kuantitas;
            }

            // Jika tidak ada buat baru
            return Kuantitas::create($data);
        });
    }

    public function update(Kuantitas $kuantitas, array $data): Kuantitas
    {
        return DB::transaction(function () use ($kuantitas, $data) {
            $kuantitas->update($data);
            return $kuantitas;
        });
    }

    public function delete(Kuantitas $kuantitas): void
    {
        DB::transaction(function () use ($kuantitas) {
            $kuantitas->delete();
        });
    }
}
