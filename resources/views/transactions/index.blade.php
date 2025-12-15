<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-200 leading-tight">
                {{ __('Movimientos') }}
            </h2>
            <a href="{{ route('transactions.create') }}" class="bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-2 px-4 rounded text-sm transition">
                + Nuevo Movimiento
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            <div class="flex justify-between items-center mb-6 bg-gray-800 p-4 rounded-lg shadow">
                <a href="{{ route('transactions.index', ['month' => $prevDate->month, 'year' => $prevDate->year]) }}" class="text-gray-400 hover:text-white transition">
                    &larr; {{ $prevDate->format('M Y') }}
                </a>
                
                <h3 class="text-lg font-bold text-gray-100 uppercase tracking-wide">
                    {{ $date->locale('es')->monthName }} {{ $date->year }}
                </h3>

                <a href="{{ route('transactions.index', ['month' => $nextDate->month, 'year' => $nextDate->year]) }}" class="text-gray-400 hover:text-white transition">
                    {{ $nextDate->format('M Y') }} &rarr;
                </a>
            </div>

            <div class="bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                @if($transactions->isEmpty())
                    <div class="p-6 text-gray-400 text-center">
                        No hay movimientos registrados en este mes.
                    </div>
                @else
                    <div class="divide-y divide-gray-700">
                        @foreach($transactions as $transaction)
                            <div class="p-6 flex items-center justify-between hover:bg-gray-750 transition">
                                <div class="flex items-center space-x-4">
                                    <div class="w-10 h-10 rounded-full flex items-center justify-center text-white font-bold" style="background-color: {{ $transaction->category->color }}">
                                        {{ substr($transaction->category->name, 0, 1) }}
                                    </div>
                                    
                                    <div>
                                        <p class="text-gray-100 font-medium">{{ $transaction->category->name }}</p>
                                        <p class="text-sm text-gray-500">{{ $transaction->description ?? 'Sin descripción' }}</p>
                                        <p class="text-xs text-gray-600">{{ $transaction->date->format('d/m/Y') }} • {{ $transaction->account->name }}</p>
                                    </div>
                                </div>

                                <div class="flex flex-col items-end gap-1">
                                    <p class="text-lg font-bold {{ $transaction->category->type === 'income' ? 'text-green-400' : 'text-gray-100' }}">
                                        {{ $transaction->category->type === 'income' ? '+' : '-' }}{{ number_format($transaction->amount, 2) }}€
                                    </p>

                                    <form method="POST" action="{{ route('transactions.destroy', $transaction) }}" 
                                        onsubmit="return confirm('¿Estás seguro de que quieres eliminar este movimiento? Se ajustará el saldo de la cuenta.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs text-red-400 hover:text-red-300 transition flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            Eliminar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>