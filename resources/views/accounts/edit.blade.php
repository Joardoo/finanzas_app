<x-app-layout>
    <x-slot name="title">Editar Cuenta</x-slot>

    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">
            Editar: {{ $account->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-md mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-gray-800 overflow-hidden shadow-lg sm:rounded-lg border border-gray-700 p-6">
                
                <form action="{{ route('accounts.update', $account) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- CAMPO NOMBRE -->
                    <div class="mb-4">
                        <label class="block text-gray-300 text-sm font-bold mb-2">Nombre:</label>
                        <input type="text" name="name" value="{{ old('name', $account->name) }}" 
                               class="bg-gray-900 border border-gray-600 text-white text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5" 
                               required>
                    </div>

                    <!-- CAMPO TIPO -->
                    <div class="mb-4">
                        <label class="block text-gray-300 text-sm font-bold mb-2">Tipo:</label>
                        <select name="type" class="bg-gray-900 border border-gray-600 text-white text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5">
                            <option value="Efectivo" {{ old('type', $account->type) == 'Efectivo' ? 'selected' : '' }}>Efectivo</option>
                            <option value="Banco" {{ old('type', $account->type) == 'Banco' ? 'selected' : '' }}>Banco</option>
                            <option value="Tarjeta de Crédito" {{ old('type', $account->type) == 'Tarjeta de Crédito' ? 'selected' : '' }}>Tarjeta de Crédito</option>
                            <option value="Inversión" {{ old('type', $account->type) == 'Inversión' ? 'selected' : '' }}>Inversión</option>
                        </select>
                    </div>

                    <!-- CAMPO SALDO -->
                    <div class="mb-6">
                        <label class="block text-gray-300 text-sm font-bold mb-2">Saldo:</label>
                        <input type="number" step="0.01" name="balance" value="{{ old('balance', $account->balance) }}" 
                               class="bg-gray-900 border border-gray-600 text-white text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5" 
                               required>
                    </div>

                    <div class="flex items-center justify-between">
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition">
                            Actualizar
                        </button>
                        
                        <a href="{{ route('accounts.index') }}" class="text-gray-400 hover:text-white text-sm">
                            Cancelar
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>