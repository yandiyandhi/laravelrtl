<?php

namespace App\Http\Controllers;

use App\Models\Level;
use Illuminate\Http\Request;
use App\Http\Requests\LevelRequest;
use App\Http\Requests\UbahLevelRequest;
use App\Services\Level\LevelService;

class LevelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $level = Level::orderBy('nama_level')->paginate(10);
        return view('masterdata.data_ref.datalevel.lavel', compact('level'));
    }

    public function store(LevelRequest $request, LevelService $levelservice)
    {
        $levelservice->store($request->validated());
        return redirect()->back()->with('success', 'Level berhasil ditambahkan');
    }

    public function update(UbahLevelRequest $request, Level $level, LevelService $levelservice)
    {
        $levelservice->update($level, $request->validated());
        return redirect()->back()->with('success', 'Level berhasil diubah.');
    }

    public function destroy(Level $level, LevelService $levelservice)
    {
        $levelservice->delete($level);

        return redirect()->back()->with('success', 'Level berhasil dihapus');
    }
}