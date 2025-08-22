<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index() {
        $dokter = [
            'nama' => 'dr. Kevyn Renaldy Wiratama Popang',
            'spesialis' => 'Dokter Umum',
            'sip' => '440/006/DPM_PTSP/SIOPM/V/2025',
            'alamat' => 'Jl. Trans Sulawesi-Labota, Bahodopi - Morowali, Prov. Sulawesi Tengah',
            'telepon' => '081242319773 / 081520346790',
            'jadwal' => [
                'senin-sabtu' => '08.00 - 20.00 WITA',
                'minggu' => '10.00 - 16.00 WITA'
            ]
        ];

        return view('home', compact('dokter'));
    }
}
