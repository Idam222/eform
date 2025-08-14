<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LandServiceController extends Controller
{
    public function index()
    {
        return view('daftar_layanan');
    }

    public function infoBlokir()
    {
        return view('info.blokir');
    }

    public function infoSk()
    {
        return view('info.sk');
    }

    public function infoPengukuranTanah()
    {
        return view('info.pengukuran_tanah');
    }

    public function formBlokirCabutSita()
    {
        return view('form.blokir_cabut_sita');
    }
}