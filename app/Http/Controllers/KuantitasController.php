<?php

namespace App\Http\Controllers;

use App\Http\Requests\KuantitasRequest;
use App\Http\Requests\UbahKuantitasRequest;
use App\Models\Kuantitas;
use App\Services\Kuantitas\KuantitasService;
use Illuminate\Http\Request;

class KuantitasController extends Controller
{
    public function index()
    {
        $qty = Kuantitas::orderBy('nama_kuantitas')->get();
        return view('masterdata.data_ref.datakuantitas.kuantitas', compact('qty'));
    }

    public function store(KuantitasRequest $request, KuantitasService $qtyservice)
    {
        $qtyservice->store($request->validated());
        return redirect()->back()->with('success', "Kuantitas berhasi ditambahkan.");
    }

    public function update(UbahKuantitasRequest $ubahKuantitas, Kuantitas $kuantitas, KuantitasService $kuantitasservice)
    {
        $kuantitasservice->update($kuantitas, $ubahKuantitas->validated());

        return redirect()->back()->with('success', "Kuantitas berhasi diubah.");
    }

    public function destroy(Kuantitas $kuantitas, KuantitasService $kuantitasservice)
    {
        $kuantitasservice->delete($kuantitas);

        return redirect()->back()->with('success', 'Produk berhasil dihapus');
    }
}
