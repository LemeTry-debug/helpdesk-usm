<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Helpdesk TI Kampus</title>
</head>
<body>
    <h1>Daftar tiket</h1>
    <ul>
        @foreach ($tickets as $ticket)
            <li>{{ $ticket->id }} {{ $ticket->title }} ({{ $ticket->status }})</li>
        @endforeach
    </ul>
</body>
</html>
