<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Freelance Project Manager')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen">
    @if(session('jwt_token'))
    <nav class="bg-white shadow">
        <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
            <div class="flex items-center gap-6">
                <a href="{{ route('dashboard') }}" class="text-lg font-semibold text-gray-800">Freelance PM</a>
                <a href="{{ route('clients.index') }}" class="text-sm text-gray-600 hover:text-blue-600">Clients</a>
                <a href="{{ route('projects.index') }}" class="text-sm text-gray-600 hover:text-blue-600">Projects</a>
            </div>
            <div class="flex items-center gap-4">
                <span class="text-sm text-gray-600">
                    {{ session('user')['name'] ?? '' }}
                    <span class="ml-1 inline-block px-2 py-0.5 text-xs rounded bg-blue-100 text-blue-700">{{ session('user')['role'] ?? '' }}</span>
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-sm text-red-600 hover:underline">Logout</button>
                </form>
            </div>
        </div>
    </nav>
    @endif

    <main class="max-w-6xl mx-auto px-4 py-8">
        @if(session('success'))
            <div class="mb-4 rounded bg-green-100 text-green-800 px-4 py-2 text-sm">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="mb-4 rounded bg-red-100 text-red-800 px-4 py-2 text-sm">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
