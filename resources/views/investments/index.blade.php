<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-200 leading-tight">
            {{ __('Cartera de Inversiones') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 border-b-4 border-blue-500">
                    <p class="text-sm text-gray-400">Total Invertido</p>
                    <p class="text-2xl font-bold text-gray-100">{{ number_format($totalInvested, 2) }}€</p>
                </div>
                
                <div class="bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 border-b-4 border-purple-500">
                    <p class="text-sm text-gray-400">Valor Actual</p>
                    <p class="text-2xl font-bold text-gray-100">{{ number_format($totalValue, 2) }}€</p>
                </div>

                <div class="bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 border-b-4 {{ $totalProfit >= 0 ? 'border-green-500' : 'border-red-500' }}">
                    <p class="text-sm text-gray-400">Resultado Total</p>
                    <div class="flex items-end gap-2">
                        <p class="text-2xl font-bold {{ $totalProfit >= 0 ? 'text-green-400' : 'text-red-400' }}">
                            {{ $totalProfit >= 0 ? '+' : '' }}{{ number_format($totalProfit, 2) }}€
                        </p>
                        <span class="text-sm mb-1 {{ $totalRoi >= 0 ? 'text-green-400' : 'text-red-400' }}">
                            ({{ number_format($totalRoi, 2) }}%)
                        </span>
                    </div>
                </div>
            </div>


            <!--barra % distribución cartera -->
            <div class="bg-gray-800 p-6 rounded-lg shadow-sm border border-gray-700">
                <h3 class="text-sm font-medium text-gray-400 mb-4 uppercase tracking-wide">Distribución de Cartera</h3>
                
                <div class="w-full h-8 bg-gray-700 rounded-full overflow-hidden flex shadow-inner">
                    <div style="width: {{ $variablePct }}%" 
                         class="bg-blue-600 h-full flex items-center justify-center text-xs font-bold text-white transition-all duration-1000 ease-out relative group">
                        @if($variablePct > 5) {{ $variablePct }}% @endif
                        <div class="absolute bottom-full mb-2 hidden group-hover:block bg-black text-white text-xs rounded py-1 px-2 whitespace-nowrap">
                            Renta Variable: {{ number_format($variableValue, 2) }}€
                        </div>
                    </div>

                    <div style="width: {{ $fixedPct }}%" 
                         class="bg-yellow-500 h-full flex items-center justify-center text-xs font-bold text-gray-900 transition-all duration-1000 ease-out relative group">
                        @if($fixedPct > 5) {{ $fixedPct }}% @endif
                         <div class="absolute bottom-full mb-2 hidden group-hover:block bg-black text-white text-xs rounded py-1 px-2 whitespace-nowrap">
                            Renta Fija: {{ number_format($fixedValue, 2) }}€
                        </div>
                    </div>
                </div>

                <div class="flex justify-between text-xs mt-3 text-gray-400 px-1">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 bg-blue-600 rounded-full shadow"></span>
                        <span>Renta Variable ({{ number_format($variableValue, 0) }}€)</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span>Renta Fija ({{ number_format($fixedValue, 0) }}€)</span>
                        <span class="w-3 h-3 bg-yellow-500 rounded-full shadow"></span>
                    </div>
                </div>
            </div>







            <div class="bg-gray-800 p-6 rounded-lg shadow-sm border border-gray-700">
                <h3 class="text-lg font-medium text-gray-200 mb-4">Añadir Nuevo Activo</h3>
                
                <form action="{{ route('investments.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-6 gap-4 items-end">
                    @csrf
                    
                    <div class="col-span-1">
                        <label class="text-xs text-gray-400 block mb-1">Broker / Cuenta</label>
                        <select name="account_id" class="w-full bg-gray-900 border-gray-700 rounded text-gray-300 text-sm focus:ring-indigo-500">
                            <option value="">-- Suelto --</option>
                            @foreach($accounts as $account)
                                <option value="{{ $account->id }}">{{ $account->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-span-1">
                        <label class="text-xs text-gray-400 block mb-1">Nombre Activo</label>
                        <input type="text" name="name" placeholder="Ej: Vanguard Global" class="w-full bg-gray-900 border-gray-700 rounded text-gray-300 text-sm focus:ring-indigo-500" required>
                    </div>

                    <div class="col-span-1">
                        <label class="text-xs text-gray-400 block mb-1">Tipo</label>
                        <select name="type" class="w-full bg-gray-900 border-gray-700 rounded text-gray-300 text-sm focus:ring-indigo-500">
                            <option value="variable">Renta Variable</option>
                            <option value="fixed">Renta Fija</option>
                        </select>
                    </div>

                    <div class="col-span-1">
                        <label class="text-xs text-gray-400 block mb-1">Inversión (€)</label>
                        <input type="number" step="0.01" name="invested_amount" placeholder="0.00" class="w-full bg-gray-900 border-gray-700 rounded text-gray-300 text-sm focus:ring-indigo-500" required>
                    </div>

                    <div class="col-span-1">
                        <label class="text-xs text-gray-400 block mb-1">Fecha Compra</label>
                        <input type="date" name="date" value="{{ date('Y-m-d') }}" class="w-full bg-gray-900 border-gray-700 rounded text-gray-300 text-sm focus:ring-indigo-500">
                    </div>

                    <div class="col-span-1">
                        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-2 rounded transition text-sm font-bold">
                            + Añadir
                        </button>
                    </div>
                </form>
            </div>

            <div class="bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border border-gray-700">
                <table class="min-w-full divide-y divide-gray-700">
                    <thead class="bg-gray-900">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Activo / Cuenta</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Fecha</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-400 uppercase tracking-wider">Invertido</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-400 uppercase tracking-wider">Valor Actual</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-400 uppercase tracking-wider">P/L (€)</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-400 uppercase tracking-wider"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700 bg-gray-800">
                        @forelse($investments as $inv)
                            <tr class="hover:bg-gray-750 transition">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-3 h-3 rounded-full mr-3 {{ $inv->type == 'variable' ? 'bg-blue-500' : 'bg-yellow-500' }}"></div>
                                        <div>
                                            <div class="text-sm font-medium text-white">{{ $inv->name }}</div>
                                            <div class="text-xs text-gray-500">
                                                {{ $inv->account ? $inv->account->name : 'Sin cuenta' }} 
                                                <span class="ml-1 text-gray-600">({{ $inv->ticker ?? $inv->type }})</span>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400">
                                    {{ $inv->date->format('d/m/Y') }}
                                </td>
                                
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300 text-right">
                                    {{ number_format($inv->invested_amount, 2) }}€
                                </td>
                                
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <form action="{{ route('investments.update-value', $inv) }}" method="POST" class="flex justify-end items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" step="0.01" name="current_value" value="{{ $inv->current_value }}" 
                                            class="w-24 text-right bg-gray-900 border border-gray-600 rounded text-sm text-white py-1 px-2 focus:ring-indigo-500 focus:border-indigo-500">
                                        <button type="submit" class="text-gray-500 hover:text-green-400 transition" title="Guardar Valor">
                                            &#10003;
                                        </button>
                                    </form>
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <div class="text-sm font-bold {{ $inv->profit >= 0 ? 'text-green-400' : 'text-red-400' }}">
                                        {{ $inv->profit >= 0 ? '+' : '' }}{{ number_format($inv->profit, 2) }}€
                                    </div>
                                    <div class="text-xs {{ $inv->roi >= 0 ? 'text-green-500' : 'text-red-500' }}">
                                        {{ number_format($inv->roi, 2) }}%
                                    </div>
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <form action="{{ route('investments.destroy', $inv) }}" method="POST" onsubmit="return confirm('¿Borrar inversión?');">
                                        @csrf @method('DELETE')
                                        <button class="text-gray-600 hover:text-red-500 font-bold px-2">X</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                    No tienes inversiones registradas. ¡Añade la primera arriba!
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>