<?php

namespace Database\Seeders;

use App\Models\Ticket;
use Illuminate\Database\Seeder;

class TicketSeeder extends Seeder
{
    public function run(): void
    {
        Ticket::create([
            'title' => 'Wi-Fi lab tidak tersambung',
            'description' => 'Koneksi Wi-Fi di Lab Komputer 2 terputus sejak pagi.',
            'status' => 'open',
        ]);

        Ticket::create([
            'title' => 'Proyektor ruang belajar redup',
            'description' => 'Tampilan proyektor di ruang B.203 sangat redup dan bergaris.',
            'status' => 'in_progress',
        ]);

        Ticket::create([
            'title' => 'Tidak bisa login portal akademik',
            'description' => 'Akun mahasiswa muncul keterangan password salah setelah reset.',
            'status' => 'closed',
        ]);
    }
}
