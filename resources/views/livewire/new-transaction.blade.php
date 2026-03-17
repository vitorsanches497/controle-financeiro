<div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Descrição</label>
            <input type="text" wire:model="description"
                   placeholder="Ex: Salário, Aluguel..."
                   class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-blue-500">
            @error('description')
                <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tipo</label>
            <select wire:model="type"
                    class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                <option value="credit">↑ Entrada</option>
                <option value="debit">↓ Saída</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Valor (R$)</label>
            <input x-mask:dynamic="$money($input, ',' , ' ')"
                   wire:model="value"
                   placeholder="0,00"
                   class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm outline-none focus:ring-2 focus:ring-blue-500">
            @error('value')
                <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
            @enderror
        </div>

    </div>

    <button wire:click="save"
            wire:loading.attr="disabled"
            class="mt-4 bg-blue-600 hover:bg-blue-700 disabled:bg-gray-400 text-white font-semibold px-6 py-2.5 rounded-lg text-sm transition-colors">
        <span wire:loading.remove>💾 Salvar</span>
        <span wire:loading>Salvando...</span>
    </button>
</div>