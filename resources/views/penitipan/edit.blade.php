@extends('layouts.app')

@section('content')
<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
    <div class="p-6 bg-white border-b border-gray-200">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Edit Penitipan</h2>

        <form method="POST" action="{{ route('penitipan.update', $penitipan) }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="id_kendaraan" class="block text-sm font-medium text-gray-700">Kendaraan</label>
                <select name="id_kendaraan" id="id_kendaraan" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
                    <option value="">Pilih Kendaraan</option>
                    @foreach($kendaraans as $kendaraan)
                        <option value="{{ $kendaraan->id_kendaraan }}" {{ $penitipan->id_kendaraan == $kendaraan->id_kendaraan ? 'selected' : '' }}>
                            {{ $kendaraan->nopol }} - {{ $kendaraan->nama }} ({{ $kendaraan->merk }} {{ $kendaraan->jenis }})
                        </option>
                    @endforeach
                </select>
                @error('id_kendaraan')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="tgl_titip" class="block text-sm font-medium text-gray-700">Tanggal Titip</label>
                <input type="date" name="tgl_titip" id="tgl_titip" value="{{ old('tgl_titip', $penitipan->tgl_titip) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
                @error('tgl_titip')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="harga_sewa" class="block text-sm font-medium text-gray-700">Harga Sewa</label>
                <input type="number" name="harga_sewa" id="harga_sewa" value="{{ old('harga_sewa', $penitipan->harga_sewa) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required min="0">
                @error('harga_sewa')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="tgl_berakhir" class="block text-sm font-medium text-gray-700">Tanggal Berakhir (Opsional)</label>
                <input type="date" name="tgl_berakhir" id="tgl_berakhir" value="{{ old('tgl_berakhir', $penitipan->tgl_berakhir) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                @error('tgl_berakhir')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end">
                <a href="{{ route('penitipan.index') }}" class="mr-4 bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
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