<?php

namespace App\Http\Controllers;

use App\Models\Ticket;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::latest()->get();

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