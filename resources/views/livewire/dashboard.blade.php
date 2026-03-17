<div>
    {{-- CARDS DE RESUMO --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

        {{-- Saldo --}}
        <div class="bg-gradient-to-br from-blue-800 to-blue-600 rounded-2xl p-6 text-white shadow-lg">
            <p class="text-blue-200 text-xs font-semibold uppercase mb-3">Saldo Atual</p>
            <p class="text-3xl font-bold">R$ {{ number_format($user->balance, 2, ',', '.') }}</p>
            <div class="mt-4 pt-4 border-t border-blue-500">
                <p class="text-blue-100">{{ $user->name }}</p>
                <p class="text-blue-300 text-sm">{{ $user->age }} anos</p>
            </div>
        </div>

        {{-- Entradas --}}
        <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100">
            <p class="text-gray-500 text-xs font-semibold uppercase mb-3">Total Entradas</p>
            <p class="text-2xl font-bold text-green-600">
                R$ {{ number_format($totalCredit, 2, ',', '.') }}
            </p>
        </div>

        {{-- Saídas --}}
        <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100">
            <p class="text-gray-500 text-xs font-semibold uppercase mb-3">Total Saídas</p>
            <p class="text-2xl font-bold text-red-600">
                R$ {{ number_format($totalDebit, 2, ',', '.') }}
            </p>
        </div>

    </div>

    {{-- FORMULÁRIO NOVA TRANSAÇÃO --}}
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 mb-8">
        <h2 class="text-lg font-bold text-gray-800 mb-5">➕ Nova Transação</h2>
        @livewire('new-transaction')
    </div>

    {{-- HISTÓRICO --}}
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
        <h2 class="text-lg font-bold text-gray-800 mb-5">📋 Histórico</h2>

        @if($transactions->isEmpty())
            <p class="text-center text-gray-400 py-8">Nenhuma transação ainda.</p>
        @else
            <div class="space-y-3">
                @foreach($transactions as $t)
                <div class="flex items-center justify-between p-4 rounded-xl border border-gray-100 hover:bg-gray-50">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center
                                    {{ $t->type === 'credit' ? 'bg-green-100' : 'bg-red-100' }}">
                            <span class="{{ $t->type === 'credit' ? 'text-green-600' : 'text-red-600' }} font-bold">
                                {{ $t->type === 'credit' ? '↑' : '↓' }}
                            </span>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800 text-sm">{{ $t->description }}</p>
                            <p class="text-xs text-gray-400">{{ $t->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                    <span class="font-bold {{ $t->type === 'credit' ? 'text-green-600' : 'text-red-600' }}">
                        {{ $t->type === 'credit' ? '+' : '-' }} R$ {{ number_format($t->value, 2, ',', '.') }}
                    </span>
                </div>
                @endforeach
            </div>
        @endif
    </div>
</div>