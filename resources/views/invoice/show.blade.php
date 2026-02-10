@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-10 px-4">

    <div class="bg-white shadow-lg rounded-lg p-6">

        <h2 class="text-2xl font-bold text-pink-600 mb-6">
            Invoice Penyewaan
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- Gambar --}}
            <div>
                <img src="{{ asset('storage/' . $penyewaan->pakaian->gambar) }}"
                     class="rounded-lg w-full h-64 object-cover"
                     alt="Pakaian">
            </div>

            {{-- Detail --}}
            <div class="space-y-3 text-sm">
                <p><strong>Nama Penyewa:</strong> {{ $penyewaan->nama_penyewa }}</p>
                <p><strong>Nama Pakaian:</strong> {{ $penyewaan->pakaian->nama_pakaian }}</p>
                <p><strong>Model:</strong> {{ $penyewaan->pakaian->model_pakaian }}</p>
                <p><strong>Tanggal Mulai:</strong>
                    {{ \Carbon\Carbon::parse($penyewaan->tanggal_mulai)->format('d M Y') }}
                </p>
                <p><strong>Durasi:</strong> {{ $penyewaan->durasi_sewa }} Hari</p>
                <p><strong>Tanggal Selesai:</strong>
                    {{ \Carbon\Carbon::parse($penyewaan->tanggal_selesai)->format('d M Y') }}
                </p>
            </div>
        </div>

        <div class="mt-8 flex justify-between">
            <a href="{{ route('invoice.index') }}"
               class="text-pink-500 hover:underline">
                ← Kembali ke Riwayat
            </a>

            <span class="text-xs text-gray-400">
                Dibuat {{ $penyewaan->created_at->diffForHumans() }}
            </span>
        </div>

    </div>

</div>
@endsection
