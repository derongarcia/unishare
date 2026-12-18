<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin · UniShare</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
    <h1 class="h3">Admin Dashboard</h1>
    <p>Halo, {{ auth()->user()->name }} (role: {{ auth()->user()->role }})</p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-outline-danger btn-sm">Logout</button>
    </form>
</body>
</html>