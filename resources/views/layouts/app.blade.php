<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FinanceApp</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-gray-100 min-h-screen">

    {{-- MENU DO TOPO --}}
    <nav class="bg-blue-900 shadow-lg">
        <div class="max-w-7xl mx-auto px-6 h-16 flex justify-between items-center">
            <span class="text-white text-xl font-bold">💰 FinanceApp</span>
            @auth
            <div class="flex items-center gap-4">
                <span class="text-blue-200 text-sm">Olá, {{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="bg-red-600 hover:bg-red-700 text-white text-sm px-3 py-1 rounded-lg">
                        Sair
                    </button>
                </form>
            </div>
            @endauth
        </div>
    </nav>

    {{-- CONTEÚDO DE CADA TELA VEM AQUI --}}
    <main class="max-w-7xl mx-auto py-8 px-6">
        @yield('content')
    </main>

    @livewireScripts
</body>
</html>