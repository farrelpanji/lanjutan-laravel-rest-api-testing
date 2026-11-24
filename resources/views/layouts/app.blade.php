<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Toko Online')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen">
    <nav class="bg-white border-b border-slate-200 px-6 py-4 flex items-center justify-between">
        <a href="{{ route('shop.index') }}" class="font-bold text-lg text-slate-800">Toko Online</a>

        <div class="flex items-center gap-4 text-sm">
            @auth
                <span class="text-slate-600">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 rounded bg-slate-800 text-white hover:bg-slate-700">
                        Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="text-slate-700 hover:underline">Login</a>
                <a href="{{ route('register') }}" class="px-3 py-1.5 rounded bg-blue-600 text-white hover:bg-blue-500">
                    Register
                </a>
            @endauth
        </div>
    </nav>

    <main class="max-w-4xl mx-auto p-6">
        @if (session('status'))
            <div class="mb-4 p-3 rounded bg-emerald-100 text-emerald-800 text-sm">
                {{ session('status') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>