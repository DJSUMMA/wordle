<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Laravel Wordle</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
<nav class="bg-white border-b shadow-sm p-3 flex justify-between">
    <div>
        <a href="{{ route('home') }}" class="font-bold text-xl">Wordle</a>
    </div>
    <div>
        <a href="{{ route('history') }}">history</a>
    </div>
    <div>
        @auth
            <span class="me-2">{{ auth()->user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button class="btn btn-sm btn-danger">Logout</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="btn btn-sm btn-primary me-2">Login</a>
            <a href="{{ route('register') }}" class="btn btn-sm btn-success">Register</a>
        @endauth
    </div>
</nav>

<main class="container py-5">
    @yield('content')
</main>
</body>
</html>
