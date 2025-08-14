<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use setasign\Fpdi\Fpdi;

class PengukuranTanahController extends Controller
{
    public function showForm()
    {
        return view('form.pengukuran_tanah');
    }

    public function generatePdf(Request $request)
    {
        $data = $request->all();

        $pdf = new Fpdi();
        $pdf->AddPage();
        $pdf->setSourceFile(public_path('upload/PENGUKURAN BIDANG TANAH.pdf'));
        $template = $pdf->importPage(1);
        $pdf->useTemplate($template);

        $pdf->SetFont('Times', '', 12);

        // --- Data Pemberi Kuasa ---
        $pdf->SetXY(76.9, 69.8); $pdf->Write(0, $data['nama_pemberi']);
        $pdf->SetXY(76.9, 74.5); $pdf->Write(0, $data['ttl_pemberi']);
        $pdf->SetXY(76.9, 79.5); $pdf->Write(0, $data['pekerjaan_pemberi']);
        $pdf->SetXY(76.9, 84.8); $pdf->Write(0, $data['ktp_pemberi']);
        $pdf->SetXY(76.9, 86.8); $pdf->MultiCell(110, 5, $data['alamat_pemberi'], 0, 'L');

        // --- Data Penerima Kuasa ---
        $pdf->SetXY(76.9, 104);   $pdf->Write(0, $data['nama_penerima']);
        $pdf->SetXY(76.9, 108.9); $pdf->Write(0, $data['ttl_penerima']);
        $pdf->SetXY(76.9, 113.9); $pdf->Write(0, $data['pekerjaan_penerima']);
        $pdf->SetXY(76.9, 118.9); $pdf->Write(0, $data['ktp_penerima']);
        $pdf->SetXY(76.9, 121.9); $pdf->MultiCell(110, 5, $data['alamat_penerima'], 0, 'L');
        
        // --- Surat Kuasa ---
        $pdf->SetXY(68.9, 133.9);  $pdf->Write(0, $data['nomor_surat_kuasa']);
        $pdf->SetXY(115.9, 133.9); $pdf->Write(0, date('d-m-Y', strtotime($data['tanggal_surat_kuasa'])));

        // --- Detail Tanah ---
        $pdf->SetXY(76.9, 163);  $pdf->Write(0, $data['letak_tanah']);
        $pdf->SetXY(76.9, 168);  $pdf->Write(0, $data['desa']);
        $pdf->SetXY(76.9, 173);  $pdf->Write(0, $data['kecamatan']);
        $pdf->SetXY(76.9, 178);  $pdf->Write(0, $data['kabupaten']);
        $pdf->SetXY(76.9, 183);  $pdf->Write(0, $data['nomor_hak']);

        // --- Tanggal Permohonan & Tanda Tangan ---
        $pdf->SetXY(150, 250);   $pdf->Write(0, date('d-m-Y', strtotime($data['tanggal_permohonan'])));
        $pdf->SetXY(133, 276);   $pdf->Write(0, $data['nama_pemberi']);

        return $pdf->Output('I', 'Permohonan_Pengukuran_Tanah.pdf');
    }
}