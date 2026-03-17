@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center -mt-8 -mx-6 bg-gradient-to-br from-blue-900 to-blue-600 px-4 py-12">
    <div class="bg-white rounded-2xl shadow-2xl p-8 w-full max-w-md">

        <div class="text-center mb-8">
            <div class="text-6xl mb-3">💰</div>
            <h1 class="text-2xl font-bold text-gray-800">FinanceApp</h1>
            <p class="text-gray-400 text-sm mt-1">Entre para ver suas finanças</p>
        </div>

        @if ($errors->any())
        <div class="bg-red-50 text-red-600 px-4 py-3 rounded-lg mb-4 text-sm">
            ⚠️ {{ $errors->first() }}
        </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}"
                       placeholder="seu@email.com"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-blue-500"
                       required autofocus>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Senha</label>
                <input type="password" name="password"
                       placeholder="Sua senha"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-blue-500"
                       required>
            </div>
            <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg text-sm transition-colors">
                Entrar
            </button>
        </form>

        <p class="text-center text-xs text-gray-400 mt-6 bg-gray-50 p-3 rounded-lg">
            🔑 Teste: <strong>teste@teste.com</strong> / <strong>password123</strong>
        </p>
    </div>
</div>
@endsection