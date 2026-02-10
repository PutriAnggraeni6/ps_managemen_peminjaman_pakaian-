<?php

namespace App\Http\Controllers;

use App\Models\Penyewaan;
use App\Models\Pakaian;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Http\Controllers\Controller; // ← INI KUNCI

class ShopController extends Controller
{
    /**
     * =========================
     * 1. HALAMAN SHOP / LIST PRODUK
     * =========================
     */
    public function index(Request $request)
    {
        $query = Pakaian::query();

        // 🔍 Search berdasarkan nama atau model pakaian
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_pakaian', 'like', '%' . $request->search . '%')
                  ->orWhere('model_pakaian', 'like', '%' . $request->search . '%');
            });
        }

        // 📦 Ambil data pakaian (terbaru di atas)
        $pakaians = $query->latest()->get();

        return view('shop.index', compact('pakaians'));
    }

    /**
     * =========================
     * 2. HALAMAN DETAIL & FORM SEWA
     * =========================
     */
    public function sewa(Pakaian $pakaian)
    {
        // Tampilkan halaman form sewa berdasarkan pakaian yang dipilih
        return view('shop.sewa', compact('pakaian'));
    }

    /**
     * =========================
     * 3. PROSES SUBMIT SEWA (BELUM SIMPAN KE DB)
     * =========================
     * NOTE:
     * - Ini masih simulasi
     * - Nanti bisa dikembangkan ke tabel sewa
     */
    public function prosesSewa(Request $request, Pakaian $pakaian)
{
    $request->validate([
        'nama_penyewa'  => 'required|string',
        'tanggal_mulai' => 'required|date',
        'durasi_sewa'   => 'required|integer|min:1',
    ]);

    // CAST KE INTEGER (INI KUNCI)
    $durasi = (int) $request->durasi_sewa;

    $tanggalMulai   = Carbon::parse($request->tanggal_mulai);
    $tanggalSelesai = $tanggalMulai->copy()->addDays($durasi);

    $penyewaan = Penyewaan::create([
        'pakaian_id'      => $pakaian->id,
        'nama_penyewa'    => $request->nama_penyewa,
        'tanggal_mulai'   => $tanggalMulai,
        'durasi_sewa'     => $durasi,
        'tanggal_selesai' => $tanggalSelesai,
        'total_hari'      => $durasi,
    ]);

    // Kurangi stok
    $pakaian->decrement('jumlah_pakaian');

    return redirect()->route('invoice.show', $penyewaan->id);
}
}