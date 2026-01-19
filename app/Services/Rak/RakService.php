<?php

namespace App\Services\Rak;

use App\Models\Rak;
use DomainException;
use Illuminate\Support\Facades\DB;


class RakService
{
    public function generateKodeRak(): string
    {
        return DB::transaction(function () {
            $lastKode = Rak::lockForUpdate()
                ->orderBy('id', 'desc')
                ->value('kode_rak');

            $number = $lastKode ? (int) substr($lastKode, 3) + 1 : 1;

            return 'RAK' . str_pad($number, 4, '0', STR_PAD_LEFT);
        });
    }

    public function store(array $data): Rak
    {
        $data['kode_rak'] = $this->generateKodeRak();
        return Rak::create($data);
    }

    public function update(Rak $rak, array $data): Rak
    {
        return DB::transaction(function () use ($data, $rak) {
            $rak->update($data);
            return $rak;
        });
    }

    public function delete(Rak $rak): void
    {
        DB::transaction(function () use ($rak) {
            $rak->delete();
        });
    }
}