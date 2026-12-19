<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $request->merge([
            'q' => $q,
            'category_id' => $request->filled('category_id') ? $request->input('category_id') : null,
        ]);

        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
        ]);

        $categoryId = isset($validated['category_id']) ? (int) $validated['category_id'] : null;
        $q = $validated['q'] ?? '';

        $tickets = Ticket::with('category')
            ->when($q !== '', fn ($query) => $query->where('title', 'like', '%'.$q.'%'))
            ->when($categoryId !== null, fn ($query) => $query->where('category_id', $categoryId))
            ->latest()
            ->paginate(5)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('tickets.index', compact('tickets', 'q', 'categories', 'categoryId'));
    }

    public function show(Ticket $ticket)
    {
        $ticket->load('category');

        return view('tickets.show', compact('ticket'));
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