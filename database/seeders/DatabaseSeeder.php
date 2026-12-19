<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $alya = User::updateOrCreate(
            ['email' => 'alya@example.test'],
            ['name' => 'Alya Demo', 'password' => Hash::make('Latihan-123!')]
        );

        $bima = User::updateOrCreate(
            ['email' => 'bima@example.test'],
            ['name' => 'Bima Demo', 'password' => Hash::make('Latihan-123!')]
        );

        foreach (['Jaringan', 'Perangkat', 'Akun'] as $name) {
            Category::firstOrCreate(['name' => $name]);
        }

        $categories = Category::whereIn('name', ['Jaringan', 'Perangkat', 'Akun'])
            ->orderBy('id')
            ->get();

        for ($i = 1; $i <= 12; $i++) {
            $owner = $i <= 6 ? $alya : $bima;

            Ticket::updateOrCreate(
                [
                    'title' => 'Gangguan fasilitas TI nomor '.$i,
                    'user_id' => $owner->id,
                ],
                [
                    'category_id' => $categories[($i - 1) % 3]->id,
                    'description' => 'Simulasi gangguan untuk praktikum framework.',
                    'priority' => ['low', 'medium', 'high'][($i - 1) % 3],
                    'status' => 'open',
                ]
            );
        }
    }
}
