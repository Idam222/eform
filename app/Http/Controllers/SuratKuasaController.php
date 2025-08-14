<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use setasign\Fpdi\Fpdi; // Pastikan menggunakan "Fpdi"
use DateTime;

class SuratKuasaController extends Controller
{
    public function showForm()
    {
        return view('form.sk');
    }

    public function generatePdf(Request $request)
    {
        $pdf = new Fpdi(); // Pastikan menggunakan "Fpdi"
        $pdf->AddPage();
        $pdf->setSourceFile(public_path('upload/SURAT KUASA1.pdf'));
        $template = $pdf->importPage(1);
        $pdf->useTemplate($template);

        $pdf->SetFont('Arial');
        $pdf->SetFontSize(10);

        $data = $request->all();
        $tanggal = $data['tanggal'] ?? '';

        $bulanIndo = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
            7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        $tanggal_formatted = '';
        if ($tanggal) {
            $tanggal_obj = DateTime::createFromFormat('Y-m-d', $tanggal);
            if ($tanggal_obj) {
                $d = (int)$tanggal_obj->format('d');
                $m = (int)$tanggal_obj->format('m');
                $y = $tanggal_obj->format('Y');
                $tanggal_formatted = $d . ' ' . $bulanIndo[$m] . ' ' . $y;
            } else {
                $tanggal_formatted = $tanggal;
            }
        }

        // --- PEMBERI KUASA ---
        $pdf->SetXY(102, 55.5);    $pdf->Write(0, $data['nama_pemberi']);
        $pdf->SetXY(102, 60.5);    $pdf->Write(0, $data['ttl_pemberi']);
        $pdf->SetXY(102, 64.9);    $pdf->Write(0, $data['pekerjaan_pemberi']);
        $pdf->SetXY(102, 69.9);    $pdf->Write(0, $data['ktp_pemberi']);
        $pdf->SetXY(102, 72);      $pdf->MultiCell(80, 5, $data['alamat_pemberi']);

        // --- PENERIMA KUASA ---
        $pdf->SetXY(102, 97);      $pdf->Write(0, $data['nama_penerima']);
        $pdf->SetXY(102, 102);     $pdf->Write(0, $data['ttl_penerima']);
        $pdf->SetXY(102, 106.5);   $pdf->Write(0, $data['pekerjaan_penerima']);
        $pdf->SetXY(102, 111.5);   $pdf->Write(0, $data['ktp_penerima']);
        $pdf->SetXY(102, 113.9);   $pdf->MultiCell(80, 5, $data['alamat_penerima']);
        
        //--pemberi kuasa--
        $pdf->SetXY(139, 129.9);   $pdf->Write(0, $data['nama_pemberi'] . ',');

        // --- Tanggal ---
        $pdf->SetXY(126, 165.10);  $pdf->Write(0, "Kebumen, " . $tanggal_formatted);

        // --- Tanda Tangan ---
        $pdf->SetXY(40, 195);      $pdf->Write(0, $data['nama_pemberi']);
        $pdf->SetXY(135, 195);     $pdf->Write(0, $data['nama_penerima']);

        return response($pdf->Output('S', 'Surat_Kuasa_Isi.pdf'))
            ->header('Content-Type', 'application/pdf');
    }
}