<x-app-layout>
    <x-slot name="header">
        <!-- HEADER: Texto claro para fondo oscuro -->
        <h2 class="font-semibold text-xl text-gray-100 leading-tight">
            {{ __('Resumen Financiero') }}
        </h2>
    </x-slot>

    <!-- Fondo del contenedor principal oscuro -->
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- SECCIÓN 1: LAS TARJETAS DE RESUMEN (KPIs) -->
            @php
                $cuentas = $accounts ?? collect([]); 
                
                // 1. Calculamos cada grupo por separado
                $totalBanco = $cuentas->where('type', 'Banco')->sum('balance');
                $totalEfectivo = $cuentas->where('type', 'Efectivo')->sum('balance');
                $totalInversion = $cuentas->where('type', 'Inversión')->sum('balance');
                $totalDeuda = $cuentas->where('type', 'Tarjeta de Crédito')->sum('balance');

                // 2. Agrupamos para mostrar (Liquidez = Banco + Efectivo)
                $totalLiquidez = $totalBanco + $totalEfectivo;

                // 3. Patrimonio = (Liquidez + Inversiones) - Deuda
                $patrimonio = ($totalLiquidez + $totalInversion) - $totalDeuda;
            @endphp

            <!-- GRID DE TARJETAS -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                
                <!-- Tarjeta 1: Patrimonio Neto -->
                <!-- Usamos bg-gray-800 para que destaque sobre el fondo bg-gray-900 de la web -->
                <div class="bg-gray-800 overflow-hidden shadow-lg sm:rounded-lg p-6 border-l-4 border-purple-500">
                    <div class="text-gray-400 text-xs font-medium uppercase tracking-wider">Patrimonio Neto</div>
                    <div class="mt-2 text-2xl font-bold text-white">
                        {{ number_format($patrimonio, 2, ',', '.') }} €
                    </div>
                </div>

                <!-- Tarjeta 2: Liquidez -->
                <div class="bg-gray-800 overflow-hidden shadow-lg sm:rounded-lg p-6 border-l-4 border-green-500">
                    <div class="text-gray-400 text-xs font-medium uppercase tracking-wider">Liquidez (Disponible)</div>
                    <div class="mt-2 text-2xl font-bold text-green-400">
                        {{ number_format($totalLiquidez, 2, ',', '.') }} €
                    </div>
                </div>

                <!-- Tarjeta 3: Inversiones -->
                <div class="bg-gray-800 overflow-hidden shadow-lg sm:rounded-lg p-6 border-l-4 border-blue-500">
                    <div class="text-gray-400 text-xs font-medium uppercase tracking-wider">Inversiones</div>
                    <div class="mt-2 text-2xl font-bold text-blue-400">
                        {{ number_format($totalInversion, 2, ',', '.') }} €
                    </div>
                </div>

                <!-- Tarjeta 4: Deuda -->
                <div class="bg-gray-800 overflow-hidden shadow-lg sm:rounded-lg p-6 border-l-4 border-red-500">
                    <div class="text-gray-400 text-xs font-medium uppercase tracking-wider">Deuda Tarjetas</div>
                    <div class="mt-2 text-2xl font-bold text-red-400">
                        -{{ number_format($totalDeuda, 2, ',', '.') }} €
                    </div>
                </div>

            </div>

            <!-- SECCIÓN 2: PANELES INFERIORES -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <!-- Panel Izquierdo: Accesos -->
                <div class="bg-gray-800 overflow-hidden shadow-lg sm:rounded-lg p-6 border border-gray-700">
                    <h3 class="text-lg font-medium text-white mb-4">Acciones Rápidas</h3>
                    <div class="flex gap-4">
                        <a href="{{ route('accounts.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded-lg shadow-md transition duration-150 ease-in-out flex items-center gap-2">
                            <span>+</span> Nueva Cuenta
                        </a>
                        <a href="{{ route('accounts.index') }}" class="bg-gray-700 hover:bg-gray-600 text-gray-200 font-bold py-3 px-6 rounded-lg border border-gray-600 transition duration-150 ease-in-out">
                            Ver Todo
                        </a>
                    </div>
                </div>

                <!-- Panel Derecho: Estado -->
                <div class="bg-gray-800 overflow-hidden shadow-lg sm:rounded-lg p-6 border border-gray-700">
                    <h3 class="text-lg font-medium text-white mb-4">Salud Financiera</h3>
                    @if($patrimonio > 0)
                        <div class="flex items-center gap-3 text-green-400 bg-green-900/20 p-4 rounded-lg border border-green-800/50">
                            <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <div>
                                <p class="font-bold">¡Balance Positivo!</p>
                                <p class="text-sm text-green-300/80">Tus activos superan tus deudas.</p>
                            </div>
                        </div>
                    @else
                        <div class="flex items-center gap-3 text-red-400 bg-red-900/20 p-4 rounded-lg border border-red-800/50">
                            <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            <div>
                                <p class="font-bold">Atención</p>
                                <p class="text-sm text-red-300/80">Tus deudas son mayores que tus activos.</p>
                            </div>
                        </div>
                    @endif
                </div>

            </div>

        </div>
    </div>
</x-app-layout>