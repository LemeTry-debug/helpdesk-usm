@extends('layouts.app')

@section('title', 'Panel Tiket — MVP')

@section('content')
    <h1>Panel tiket MVP</h1>
    <section id="mvp">
        <label>Status pada halaman ini
            <select class="status">
                <option value="">Semua</option>
                <option value="open">open</option>
                <option value="in_progress">in_progress</option>
                <option value="resolved">resolved</option>
            </select>
        </label>
        <label>Prioritas pada halaman ini
            <select class="priority">
                <option value="">Semua</option>
                <option value="low">low</option>
                <option value="medium">medium</option>
                <option value="high">high</option>
            </select>
        </label>
        <button type="button" class="reload">Muat ulang</button>
        <p class="message" role="status"></p>
        <ul class="items"></ul>
    </section>

    <script src="{{ asset('vendor/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('vendor/underscore-1.13.7.min.js') }}"></script>
    <script src="{{ asset('vendor/backbone-1.6.0.min.js') }}"></script>
    <script src="{{ asset('js/mvp.js') }}"></script>
@endsection
