@extends('layouts.app')

@section('title', 'Buat Tiket')

@section('content')
    <h1>Buat tiket</h1>

    <form method="POST" action="{{ route('tickets.store') }}">
        @include('tickets._form')
    </form>
@endsection
