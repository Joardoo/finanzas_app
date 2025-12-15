<x-app-layout>
    <x-slot name="title">Nueva Cuenta</x-slot>

    <x-slot name="header">
        <!-- Quitamos text-gray-800 para que sea blanco -->
        <h2 class="font-semibold text-xl leading-tight">
            {{ __('Nueva Cuenta') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-md mx-auto sm:px-6 lg:px-8">
            
            <!-- TARJETA: Fondo bg-gray-800 y texto claro -->
            <div class="bg-gray-800 overflow-hidden shadow-lg sm:rounded-lg border border-gray-700 p-6">
                
                <form action="{{ route('accounts.store') }}" method="POST">
                    @csrf

                    <!-- CAMPO NOMBRE -->
                    <div class="mb-4">
                        <label class="block text-gray-300 text-sm font-bold mb-2">Nombre:</label>
                        <input type="text" name="name" placeholder="Ej: BBVA Ahorros" 
                               class="bg-gray-900 border border-gray-600 text-white text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5" 
                               required>
                    </div>

                    <!-- CAMPO TIPO -->
                    <div class="mb-4">
                        <label class="block text-gray-300 text-sm font-bold mb-2">Tipo:</label>
                        <select name="type" class="bg-gray-900 border border-gray-600 text-white text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5">
                            <option value="Efectivo">Efectivo</option>
                            <option value="Banco">Banco</option>
                            <option value="Tarjeta de Crédito">Tarjeta de Crédito</option>
                            <option value="Inversión">Inversión</option>
                        </select>
                    </div>

                    <!-- CAMPO SALDO -->
                    <div class="mb-6">
                        <label class="block text-gray-300 text-sm font-bold mb-2">Saldo Inicial:</label>
                        <input type="number" step="0.01" name="balance" placeholder="0.00" 
                               class="bg-gray-900 border border-gray-600 text-white text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5" 
                               required>
                    </div>

                    <!-- BOTONES -->
                    <div class="flex items-center justify-between">
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition">
                            Guardar Cuenta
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