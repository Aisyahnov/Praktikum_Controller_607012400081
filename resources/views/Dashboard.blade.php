<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>
    <h2>Selamat Datang di Dashboard</h2>
    <p>Halo, <b>{{ $username }}</b>! Anda berhasil login.</p>

    <a href="{{ route('login.show') }}">Logout</a>
</body>
</html>
