@extends('layouts.app')

@section('content')
<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
    <div class="p-6 bg-white border-b border-gray-200">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Edit Penyewaan</h2>

        <form method="POST" action="{{ route('penyewaan.update', $penyewaan) }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="id_titip" class="block text-sm font-medium text-gray-700">Kendaraan (dari Penitipan Aktif)</label>
                <select name="id_titip" id="id_titip" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
                    <option value="">Pilih Kendaraan</option>
                    @foreach($penitipans as $penitipan)
                        <option value="{{ $penitipan->id_titip }}" {{ $penyewaan->id_titip == $penitipan->id_titip ? 'selected' : '' }}>
                            {{ $penitipan->kendaraan->nopol }} - {{ $penitipan->kendaraan->nama }} ({{ $penitipan->kendaraan->merk }} {{ $penitipan->kendaraan->jenis }})
                        </option>
                    @endforeach
                </select>
                @error('id_titip')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="tgl_awal" class="block text-sm font-medium text-gray-700">Tanggal Awal Sewa</label>
                <input type="date" name="tgl_awal" id="tgl_awal" value="{{ old('tgl_awal', $penyewaan->tgl_awal) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
                @error('tgl_awal')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="tgl_berakhir" class="block text-sm font-medium text-gray-700">Tanggal Berakhir Sewa</label>
                <input type="date" name="tgl_berakhir" id="tgl_berakhir" value="{{ old('tgl_berakhir', $penyewaan->tgl_berakhir) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
                @error('tgl_berakhir')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            @error('overlap')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror

            <div class="flex items-center justify-end">
                <a href="{{ route('penyewaan.index') }}" class="mr-4 bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Batal
                </a>
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>
@endsection