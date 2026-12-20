<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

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

        $ticketQuery = $request->user()->tickets()->with('category')
            ->when($q !== '', fn ($query) => $query->where('title', 'like', '%'.$q.'%'))
            ->when($categoryId !== null, fn ($query) => $query->where('category_id', $categoryId));

        $statusSummary = (clone $ticketQuery)
            ->selectRaw('status, count(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $tickets = (clone $ticketQuery)->latest()->paginate(5)->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('tickets.index', compact('tickets', 'q', 'categories', 'categoryId', 'statusSummary'));
    }

    public function show(Ticket $ticket)
    {
        Gate::authorize('manage-ticket', $ticket);
        $ticket->load('category');

        return view('tickets.show', compact('ticket'));
    }

    public function create()
    {
        $ticket = new Ticket(['priority' => 'medium', 'status' => 'open']);
        $categories = Category::orderBy('name')->get();

        return view('tickets.create', compact('ticket', 'categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'title' => ['required', 'string', 'min:5', 'max:120'],
            'description' => ['required', 'string', 'min:10', 'max:2000'],
            'priority' => ['required', 'in:low,medium,high'],
        ], [
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'title.required' => 'Judul tiket wajib diisi.',
            'title.min' => 'Judul tiket minimal 5 karakter.',
            'title.max' => 'Judul tiket maksimal 120 karakter.',
            'description.required' => 'Deskripsi wajib diisi.',
            'description.min' => 'Deskripsi minimal 10 karakter.',
            'priority.in' => 'Prioritas harus bernilai low, medium, atau high.',
        ]);

        $data['status'] = 'open';

        $ticket = $request->user()->tickets()->create($data);

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('success', 'Tiket berhasil dibuat.');
    }

    public function edit(Ticket $ticket)
    {
        Gate::authorize('manage-ticket', $ticket);
        $categories = Category::orderBy('name')->get();

        return view('tickets.edit', compact('ticket', 'categories'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        Gate::authorize('manage-ticket', $ticket);
        $data = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'title' => ['required', 'string', 'min:5', 'max:120'],
            'description' => ['required', 'string', 'min:10', 'max:2000'],
            'priority' => ['required', 'in:low,medium,high'],
            'status' => ['required', 'in:open,in_progress,resolved'],
        ], [
            'status.required' => 'Status tiket wajib dipilih.',
            'status.in' => 'Status harus bernilai open, in_progress, atau resolved.',
        ]);

        $ticket->update($data);

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('success', 'Tiket diperbarui.');
    }

    public function destroy(Ticket $ticket)
    {
        Gate::authorize('manage-ticket', $ticket);
        $ticket->delete();

        return redirect()
            ->route('tickets.index')
            ->with('success', 'Tiket dihapus.');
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