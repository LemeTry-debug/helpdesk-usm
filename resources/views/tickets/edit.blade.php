@extends('layouts.app')

@section('title', 'Edit Tiket')

@section('content')
    <h1>Edit tiket</h1>

    <form method="POST" action="{{ route('tickets.update', $ticket) }}">
        @method('PUT')
        @include('tickets._form')
    </form>
@endsection
