<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePenitipanRequest;
use App\Http\Requests\UpdatePenitipanRequest;
use App\Models\Kendaraan;
use App\Models\Penitipan;
use Illuminate\Http\Request;

class PenitipanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Penitipan::with('kendaraan');

        if ($request->has('status') && $request->status) {
            if ($request->status === 'aktif') {
                $query->aktif();
            } elseif ($request->status === 'selesai') {
                $query->whereNotNull('tgl_berakhir');
            }
        }

        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->whereHas('kendaraan', function ($q) use ($search) {
                $q->where('nopol', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%")
                    ->orWhere('merk', 'like', "%{$search}%");
            });
        }

        $penitipans = $query->orderBy('merk')->orderBy('jenis')->paginate(10);

        return view('penitipan.index', compact('penitipans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kendaraans = Kendaraan::all();

        return view('penitipan.create', compact('kendaraans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePenitipanRequest $request)
    {
        Penitipan::create($request->validated());

        return redirect()->route('penitipan.index')->with('success', 'Penitipan berhasil ditambahkan.');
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
    public function edit(Penitipan $penitipan)
    {
        $kendaraans = Kendaraan::all();

        return view('penitipan.edit', compact('penitipan', 'kendaraans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePenitipanRequest $request, Penitipan $penitipan)
    {
        $penitipan->update($request->validated());

        return redirect()->route('penitipan.index')->with('success', 'Penitipan berhasil diperbarui.');
    }

    /**
     * Akhiri penitipan.
     */
    public function akhiri(Penitipan $penitipan)
    {
        if ($penitipan->tgl_berakhir) {
            return redirect()->route('penitipan.index')->with('error', 'Penitipan sudah berakhir.');
        }

        $penitipan->update(['tgl_berakhir' => now()->toDateString()]);

        return redirect()->route('penitipan.index')->with('success', 'Penitipan berhasil diakhiri.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
