@extends('layouts.app')

@section('title', 'Panel Tiket — Vue')

@section('content')
<h1>Panel tiket Vue</h1>
<div id="vue-app">
    <p role="status">@{{ message }}</p>

    <label>Cari judul pada halaman ini
        <input v-model="q">
    </label>
    <label>Status
        <select v-model="status">
            <option value="">Semua</option>
            <option value="open">open</option>
            <option value="in_progress">in_progress</option>
            <option value="resolved">resolved</option>
        </select>
    </label>
    <label>Prioritas
        <select v-model="priority">
            <option value="">Semua</option>
            <option value="low">low</option>
            <option value="medium">medium</option>
            <option value="high">high</option>
        </select>
    </label>
    <button type="button" @click="load" :disabled="busy">Muat ulang</button>

    <p>
        @{{ visible.length }} dari @{{ tickets.length }} tiket halaman ini;
        @{{ highCount }} prioritas high (halaman ini);
        @{{ meta.total }} total milik Anda.
    </p>

    <ul>
        <li v-for="ticket in visible" :key="ticket.id">
            @{{ ticket.title }} | @{{ ticket.status }} | @{{ ticket.priority }}
        </li>
        <li v-if="visible.length === 0">Tidak ada hasil pada halaman ini.</li>
    </ul>

    <h2>Buat tiket baru</h2>
    <form @submit.prevent="save">
        <label>Judul
            <input v-model.trim="form.title" minlength="5" maxlength="120" required>
        </label>
        <small>@{{ form.title.length }}/120 karakter</small>

        <label>Kategori
            <select v-model="form.category_id" required>
                <option value="">Pilih kategori</option>
                <option v-for="category in categories" :key="category.id" :value="category.id">
                    @{{ category.name }}
                </option>
            </select>
        </label>

        <label>Deskripsi
            <textarea v-model.trim="form.description" minlength="10" maxlength="2000" required></textarea>
        </label>

        <label>Prioritas
            <select v-model="form.priority">
                <option value="low">low</option>
                <option value="medium">medium</option>
                <option value="high">high</option>
            </select>
        </label>

        <ul class="error" role="alert">
            <li v-for="(messages, field) in errors" :key="field">
                @{{ field }}: @{{ messages.join(', ') }}
            </li>
        </ul>

        <button type="submit" :disabled="busy || !canSave">Simpan</button>
    </form>
</div>

<script>window.helpdeskCategories = @json($categories);</script>
<script src="{{ asset('vendor/vue-3.5.13.global.prod.js') }}"></script>
<script src="{{ asset('js/mvvm.js') }}"></script>
@endsection
