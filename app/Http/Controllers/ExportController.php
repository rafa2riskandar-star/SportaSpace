<?php

namespace App\Http\Controllers;
use Barryvdh\DomPDF\Facade\Pdf; 
use Illuminate\Http\Request;

class ExportController extends Controller
{
     public function cetakPDF()
    {
        // Mengambil seluruh data kategori
         $categories = \App\Models\Category::all();

        // Membuat PDF dari halaman Blade
        $pdf = Pdf::loadView(
            'categories.cetak',
            compact('categories')
        )->setPaper('A4', 'portrait');

        // Menampilkan laporan PDF
        return $pdf->stream('laporan-kategori.pdf');
    }
}
