<?php

namespace App\Http\Controllers;

use App\Models\Rak;
use Illuminate\Http\Request;
use App\Services\Rak\RakService;
use App\Http\Requests\RakRequest;
use App\Http\Requests\UbahRakRequest;

class RakController extends Controller
{
    public function store(RakRequest $request, RakService $rakservice)
    {
        $rakservice->store($request->validated());
        return redirect()->back()->with('success', 'Rak berhasil ditambahkan.');
    }

    public function update(UbahRakRequest $request, Rak $rak, RakService $rakservice)
    {
        $rakservice->update($rak, $request->validated());

        return redirect()->back()->with('success', 'rak berhasil diubah');
    }

    public function destroy(Rak $rak, RakService $rakservice)
    {
        $rakservice->delete($rak);

        return redirect()->back()->with('success', 'Rak berhasil dihapus');
    }
}