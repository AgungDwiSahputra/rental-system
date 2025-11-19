@extends('layouts.app')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Dashboard</h1>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-blue-500 rounded-md flex items-center justify-center">
                                <span class="text-white text-sm font-bold">K</span>
                            </div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Total Kendaraan</dt>
                                <dd class="text-lg font-medium text-gray-900">{{ $totalKendaraan }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-green-500 rounded-md flex items-center justify-center">
                                <span class="text-white text-sm font-bold">T</span>
                            </div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Titip Aktif</dt>
                                <dd class="text-lg font-medium text-gray-900">{{ $totalTitipAktif }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-yellow-500 rounded-md flex items-center justify-center">
                                <span class="text-white text-sm font-bold">S</span>
                            </div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Sewa Aktif</dt>
                                <dd class="text-lg font-medium text-gray-900">{{ $totalSewaAktif }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-purple-500 rounded-md flex items-center justify-center">
                                <span class="text-white text-sm font-bold">A</span>
                            </div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Tersedia</dt>
                                <dd class="text-lg font-medium text-gray-900">{{ $totalTersedia }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Transactions -->
        <div class="bg-white shadow overflow-hidden sm:rounded-md">
            <div class="px-4 py-5 sm:px-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900">Transaksi Terbaru</h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-500">Daftar transaksi penitipan dan penyewaan terbaru.</p>
            </div>
            <ul role="list" class="divide-y divide-gray-200">
                @forelse($recentTransactions as $transaction)
                    <li>
                        <div class="px-4 py-4 sm:px-6">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        @if($transaction['type'] === 'penitipan')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Penitipan</span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Penyewaan</span>
                                        @endif
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">
                                            @if($transaction['type'] === 'penitipan')
                                                {{ $transaction['data']->kendaraan->nopol }} - {{ $transaction['data']->kendaraan->nama }}
                                            @else
                                                {{ $transaction['data']->penitipan->kendaraan->nopol }} - {{ $transaction['data']->penitipan->kendaraan->nama }}
                                            @endif
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            @if($transaction['type'] === 'penitipan')
                                                Penitipan mulai {{ $transaction['data']->tgl_titip }}
                                            @else
                                                Sewa dari {{ $transaction['data']->tgl_awal }} sampai {{ $transaction['data']->tgl_berakhir }}
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="text-sm text-gray-500">
                                    {{ $transaction['date']->format('d/m/Y H:i') }}
                                </div>
                            </div>
                        </div>
                    </li>
                @empty
                    <li>
                        <div class="px-4 py-4 sm:px-6 text-center text-gray-500">
                            Belum ada transaksi.
                        </div>
                    </li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection