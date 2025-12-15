<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-200 leading-tight">
            {{ __('Nuevo Movimiento') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-100">
                    
                    <form method="POST" action="{{ route('transactions.store') }}" class="space-y-6">
                        @csrf

                        <div>
                            <label for="amount" class="block text-sm font-medium text-gray-400">Cantidad (€)</label>
                            <div class="mt-1 relative rounded-md shadow-sm">
                                <input type="number" step="0.01" name="amount" id="amount" required autofocus
                                    class="block w-full rounded-md border-0 py-4 pl-4 pr-12 text-gray-100 bg-gray-900 ring-1 ring-inset ring-gray-700 placeholder:text-gray-500 focus:ring-2 focus:ring-inset focus:ring-indigo-500 text-3xl font-bold"
                                    placeholder="0.00">
                            </div>
                            @error('amount') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            
                            <div>
                                <x-input-label for="account_id" :value="__('Cuenta')" class="text-gray-300" />
                                <select id="account_id" name="account_id" class="mt-1 block w-full border-gray-700 bg-gray-900 text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    @foreach($accounts as $account)
                                        <option value="{{ $account->id }}">
                                            {{ $account->name }} ({{ number_format($account->balance, 2) }}€)
                                        </option>
                                    @endforeach
                                </select>
                                @error('account_id') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <x-input-label for="category_id" :value="__('Categoría')" class="text-gray-300" />
                                <select id="category_id" name="category_id" class="mt-1 block w-full border-gray-700 bg-gray-900 text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    <option disabled selected>Selecciona...</option>
                                    
                                    <optgroup label="Gastos" class="bg-gray-800">
                                        @foreach($categories->where('type', 'expense') as $category)
                                            <option value="{{ $category->id }}">🔴 {{ $category->name }}</option>
                                        @endforeach
                                    </optgroup>

                                    <optgroup label="Ingresos" class="bg-gray-800">
                                        @foreach($categories->where('type', 'income') as $category)
                                            <option value="{{ $category->id }}">🟢 {{ $category->name }}</option>
                                        @endforeach
                                    </optgroup>
                                </select>
                                @error('category_id') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <div>
                                <x-input-label for="date" :value="__('Fecha')" class="text-gray-300" />
                                <input type="date" name="date" id="date" value="{{ date('Y-m-d') }}"
                                    class="mt-1 block w-full border-gray-700 bg-gray-900 text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                @error('date') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <x-input-label for="description" :value="__('Descripción (Opcional)')" class="text-gray-300" />
                                <input type="text" name="description" id="description" placeholder="Ej: Cena con amigos"
                                    class="mt-1 block w-full border-gray-700 bg-gray-900 text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-6 pt-6 border-t border-gray-700 gap-4">
                            <a href="{{ route('transactions.index') }}" class="text-sm text-gray-400 hover:text-gray-100 transition">
                                Cancelar
                            </a>
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 active:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Guardar Movimiento
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>