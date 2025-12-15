<x-app-layout>
    <x-slot name="title">Mis Cuentas</x-slot>

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <!-- Quitamos clases de color aquí para que herede del Layout -->
            <h2 class="font-semibold text-xl leading-tight">
                {{ __('Mis Cuentas') }}
            </h2>
            <a href="{{ route('accounts.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded transition">
                + Nueva Cuenta
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- TARJETA PRINCIPAL: Fondo oscuro y borde sutil -->
            <div class="bg-gray-800 overflow-hidden shadow-lg sm:rounded-lg border border-gray-700">
                
                <div class="p-6 text-gray-100">
                    
                    @if ($accounts->isEmpty())
                        <div class="text-center py-10 text-gray-400">
                            <p>No tienes cuentas registradas todavía.</p>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <!-- TABLA OSCURA -->
                            <table class="min-w-full divide-y divide-gray-700">
                                <thead class="bg-gray-700">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">
                                            Nombre
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">
                                            Tipo
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-300 uppercase tracking-wider">
                                            Saldo
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-300 uppercase tracking-wider">
                                            Acciones
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-gray-800 divide-y divide-gray-700">
                                    @foreach ($accounts as $account)
                                        <tr class="hover:bg-gray-700 transition-colors duration-150">
                                            
                                            <!-- Nombre -->
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">
                                                {{ $account->name }}
                                            </td>

                                            <!-- Tipo (Badges de colores) -->
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                                @php
                                                    $colors = [
                                                        'Banco' => 'bg-blue-900 text-blue-200 border border-blue-700',
                                                        'Efectivo' => 'bg-green-900 text-green-200 border border-green-700',
                                                        'Tarjeta de Crédito' => 'bg-red-900 text-red-200 border border-red-700',
                                                        'Inversión' => 'bg-purple-900 text-purple-200 border border-purple-700',
                                                    ];
                                                    $badgeClass = $colors[$account->type] ?? 'bg-gray-700 text-gray-300';
                                                @endphp
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $badgeClass }}">
                                                    {{ $account->type }}
                                                </span>
                                            </td>

                                            <!-- Saldo -->
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-bold {{ $account->type == 'Tarjeta de Crédito' ? 'text-red-400' : 'text-green-400' }}">
                                                {{ $account->saldo_euro }}
                                            </td>

                                            <!-- Acciones -->
                                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                <div class="flex justify-end gap-3">
                                                    <a href="{{ route('accounts.edit', $account) }}" class="text-indigo-400 hover:text-indigo-300">
                                                        Editar
                                                    </a>
                                                    
                                                    <form action="{{ route('accounts.destroy', $account) }}" method="POST" onsubmit="return confirm('¿Borrar esta cuenta?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-red-400 hover:text-red-300">
                                                            Borrar
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>