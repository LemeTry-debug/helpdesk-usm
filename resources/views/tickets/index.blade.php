@extends('layouts.app')

@section('title', 'Daftar Tiket')

@section('content')
    @php
        $statusLabels = [
            'open' => 'Open',
            'in_progress' => 'In Progress',
            'resolved' => 'Resolved',
        ];
    @endphp

    <h1>Daftar tiket</h1>
    <p><a href="{{ route('tickets.create') }}">Buat tiket</a></p>

    <form method="GET" action="{{ route('tickets.index') }}">
        <label for="q">Cari judul</label>
        <input type="search" id="q" name="q" value="{{ $q }}" maxlength="120">

        <label for="category_id">Kategori</label>
        <select id="category_id" name="category_id">
            <option value="">Semua kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected($categoryId === $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <button type="submit">Cari</button>
        <a href="{{ route('tickets.index') }}">Reset</a>
    </form>

    @if ($categoryId !== null)
        @php($selectedCategory = $categories->firstWhere('id', $categoryId))
        @if ($selectedCategory)
            <p>Kategori terpilih: {{ $selectedCategory->name }}</p>
        @endif
    @endif

    <p>Total: {{ $tickets->total() }}</p>
    <p>
        Ringkasan status pada seluruh hasil pencarian/filter (bukan hanya halaman aktif):
        open={{ $statusSummary->get('open', 0) }},
        in_progress={{ $statusSummary->get('in_progress', 0) }},
        resolved={{ $statusSummary->get('resolved', 0) }}.
    </p>

    <table>
        <thead>
            <tr>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Prioritas</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($tickets as $ticket)
                <tr>
                    <td><a href="{{ route('tickets.show', $ticket) }}">{{ $ticket->title }}</a></td>
                    <td>{{ $ticket->category?->name ?? '-' }}</td>
                    <td>{{ $ticket->priority }}</td>
                    <td>
                        <span class="badge badge-{{ $ticket->status }}">
                            {{ $statusLabels[$ticket->status] ?? $ticket->status }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Belum ada tiket yang sesuai.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if ($tickets->previousPageUrl())
        <a href="{{ $tickets->previousPageUrl() }}">Sebelumnya</a>
    @endif

    @if ($tickets->nextPageUrl())
        <a href="{{ $tickets->nextPageUrl() }}">Berikutnya</a>
    @endif
@endsection
