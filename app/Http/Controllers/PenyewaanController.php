<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePenyewaanRequest;
use App\Http\Requests\UpdatePenyewaanRequest;
use App\Models\Penitipan;
use App\Models\Penyewaan;
use Illuminate\Http\Request;

class PenyewaanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Penyewaan::with('penitipan.kendaraan');

        if ($request->has('status') && $request->status) {
            if ($request->status === 'aktif') {
                $query->aktif();
            } elseif ($request->status === 'selesai') {
                $query->where('tgl_berakhir', '<', now()->toDateString());
            }
        }

        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->whereHas('penitipan.kendaraan', function ($q) use ($search) {
                $q->where('nopol', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%")
                    ->orWhere('merk', 'like', "%{$search}%");
            });
        }

        $penyewaans = $query->paginate(10);

        return view('penyewaan.index', compact('penyewaans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $penitipans = Penitipan::with('kendaraan')->aktif()->get();

        return view('penyewaan.create', compact('penitipans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePenyewaanRequest $request)
    {
        Penyewaan::create($request->validated());

        return redirect()->route('penyewaan.index')->with('success', 'Penyewaan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Penyewaan $penyewaan)
    {
        $penitipans = Penitipan::with('kendaraan')->aktif()->get();

        return view('penyewaan.edit', compact('penyewaan', 'penitipans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePenyewaanRequest $request, Penyewaan $penyewaan)
    {
        $penyewaan->update($request->validated());

        return redirect()->route('penyewaan.index')->with('success', 'Penyewaan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Penyewaan $penyewaan)
    {
        $penyewaan->delete();

        return redirect()->route('penyewaan.index')->with('success', 'Penyewaan berhasil dihapus.');
    }
}
