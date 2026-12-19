<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;

class P02AdditionalSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::firstOrCreate(['name' => 'Layanan Akademik Digital']);
        $alya = User::where('email', 'alya@example.test')->firstOrFail();
        $bima = User::where('email', 'bima@example.test')->firstOrFail();

        Ticket::updateOrCreate(
            ['title' => 'Akses portal akademik tidak tersedia', 'user_id' => $alya->id],
            [
                'category_id' => $category->id,
                'description' => 'Latihan tiket Layanan Akademik Digital untuk Alya.',
                'priority' => 'high',
                'status' => 'open',
            ]
        );

        Ticket::updateOrCreate(
            ['title' => 'Pembayaran akademik belum sinkron', 'user_id' => $bima->id],
            [
                'category_id' => $category->id,
                'description' => 'Latihan tiket Layanan Akademik Digital untuk Bima.',
                'priority' => 'medium',
                'status' => 'open',
            ]
        );
    }
}
