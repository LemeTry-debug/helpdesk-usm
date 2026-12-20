<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Helpdesk TI Kampus')</title>
    <style>
        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            border: 1px solid transparent;
        }
        .badge-open {
            background: #fef3c7;
            color: #92400e;
            border-color: #f59e0b;
        }
        .badge-in_progress {
            background: #dbeafe;
            color: #1e40af;
            border-color: #3b82f6;
        }
        .badge-resolved {
            background: #dcfce7;
            color: #166534;
            border-color: #22c55e;
        }
    </style>
</head>
<body>
    <nav>
        @auth
            <span>Masuk sebagai {{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}" style="display:inline">
                @csrf
                <button type="submit">Keluar</button>
            </form>
        @endauth
    </nav>

    @if (session('success'))
        <div role="alert">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div role="alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</body>
</html>
