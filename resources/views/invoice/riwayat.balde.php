@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto py-10 px-4">

    <h1 class="text-2xl font-bold mb-6 text-pink-600">
        Riwayat Penyewaan
    </h1>

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-pink-100 text-pink-700">
                <tr>
                    <th class="px-4 py-3 text-left">Nama Penyewa</th>
                    <th class="px-4 py-3">Pakaian</th>
                    <th class="px-4 py-3">Tanggal Mulai</th>
                    <th class="px-4 py-3">Durasi</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($penyewaans as $item)
                    <tr class="border-t hover:bg-gray-50">
                        <td class="px-4 py-3">
                            {{ $item->nama_penyewa }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            {{ $item->pakaian->nama_pakaian ?? '-' }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            {{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d M Y') }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            {{ $item->durasi_sewa }} Hari
                        </td>
                        <td class="px-4 py-3 text-center">
                            <a href="{{ route('invoice.show', $item->id) }}"
                               class="bg-pink-500 hover:bg-pink-600 text-white px-4 py-2 rounded text-xs">
                                Lihat Invoice
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-6 text-gray-500">
                            Belum ada data penyewaan
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
