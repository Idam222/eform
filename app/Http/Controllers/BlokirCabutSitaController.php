<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use setasign\Fpdi\Fpdi;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf; // Tambahkan di bagian atas file (setelah namespace dan use lain)

class BlokirCabutSitaController extends Controller
{
    public function showForm()
    {
        return view('form.blokir_cabut_sita');
    }

    public function generatePdf(Request $request)
    {
        $data = [
            'nama' => $request->input('nama'),
            'umur' => $request->input('umur'),
            'pekerjaan' => $request->input('pekerjaan'),
            'no_ktp' => $request->input('no_ktp'),
            'telepon' => $request->input('telepon'),
            'alamat' => $request->input('alamat'),
            'email' => $request->input('email'),
            'lokasi' => $request->input('lokasi'),
            'kelurahan' => $request->input('kelurahan'),
            'kecamatan' => $request->input('kecamatan'),
            'kota' => $request->input('kota'),
            'nomor_hak' => $request->input('nomor_hak'),
            'tanggal' => $request->input('tanggal'),
        ];

        $pdf = Pdf::loadView('pdf.blokir_cabut_sita', $data);
        return $pdf->download('blokir_cabut_sita.pdf');
    }
}
