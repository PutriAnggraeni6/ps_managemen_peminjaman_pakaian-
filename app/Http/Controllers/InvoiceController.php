<?php

namespace App\Http\Controllers;

use App\Models\Penyewaan;
use App\Http\Controllers\Controller;

class InvoiceController extends Controller
{
    /**
     * Menampilkan detail invoice
     */
    public function show(Penyewaan $penyewaan)
    {
        return view('invoice.show', compact('penyewaan'));
    }

    /**
     * Menampilkan riwayat penyewaan
     */
    public function index()
    {
        $penyewaans = Penyewaan::latest()->get();
        return view('invoice.riwayat', compact('penyewaans'));
    }
}
