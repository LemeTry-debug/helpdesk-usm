@extends('layouts.app')

@section('title', 'Masuk Helpdesk')

@section('content')
    <h1>Masuk Helpdesk</h1>
    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <label>Email
            <input type="email" name="email" value="{{ old('email') }}" required>
        </label>
        @error('email')
            <div>{{ $message }}</div>
        @enderror

        <label>Password
            <input type="password" name="password" required autocomplete="current-password">
        </label>
        @error('password')
            <div>{{ $message }}</div>
        @enderror

        <button type="submit">Masuk</button>
    </form>
@endsection
