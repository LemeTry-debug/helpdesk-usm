@extends('layouts.app')

@section('title', $ticket->title)

@section('content')
    @php
        $statusLabels = [
            'open' => 'Open',
            'in_progress' => 'In Progress',
            'resolved' => 'Resolved',
        ];
    @endphp

    <h1>{{ $ticket->title }}</h1>
    <p><strong>Kategori:</strong> {{ $ticket->category?->name ?? '-' }}</p>
    <p><strong>Prioritas:</strong> {{ $ticket->priority }}</p>
    <p>
        <strong>Status:</strong>
        <span class="badge badge-{{ $ticket->status }}">
            {{ $statusLabels[$ticket->status] ?? $ticket->status }}
        </span>
    </p>
    <p><strong>Deskripsi:</strong></p>
    <div style="white-space: pre-wrap;">{{ $ticket->description }}</div>
    <p>
        <a href="{{ route('tickets.edit', $ticket) }}">Edit</a>
    </p>
    <form method="POST" action="{{ route('tickets.destroy', $ticket) }}"
        onsubmit="return confirm('Hapus tiket ini?')">
        @csrf
        @method('DELETE')
        <button type="submit">Hapus</button>
    </form>
    <p><a href="{{ route('tickets.index') }}">Kembali ke daftar tiket</a></p>
@endsection
