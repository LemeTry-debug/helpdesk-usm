<?php

namespace App\Http\Controllers;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = [
            ['id' => 1, 'title' => 'Wi-Fi lab tidak tersambung'],
            ['id' => 2, 'title' => 'Proyektor ruang belajar redup'],
        ];

        return view('tickets.index', compact('tickets'));
    }

    public function profil()
    {
        $pelapor = [
            'nama' => 'Raka Pratama',
            'prodi' => 'Teknik Informatika',
        ];

        $jenisMasalah = [
            'Jaringan & Akses Internet (Wi-Fi / LAN)',
            'Perangkat Ruang Kelas & Lab (Proyektor / PC / Printer)',
            'Akun & Layanan Sistem Kampus (Email / Portal)',
        ];

        return view('tickets.profil', compact('pelapor', 'jenisMasalah'));
    }
}