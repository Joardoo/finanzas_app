<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon; //manejar fechas

class TransactionController extends Controller
{
    // Mostrar el formulario para crear un movimiento
    public function create()
    {
        // Obtenemos las cuentas y categorías del usuario para llenar los desplegables
        $accounts = Account::where('user_id', Auth::id())->get();
        $categories = Category::where('user_id', Auth::id())->get();

        return view('transactions.create', compact('accounts', 'categories'));
    }

    // Guardar el movimiento en la base de datos
    public function store(Request $request)
    {
        // 1. Validamos que los datos vengan bien
        $validated = $request->validate([
            'account_id' => 'required|exists:accounts,id',
            'category_id' => 'required|exists:categories,id',
            'amount' => 'required|numeric|min:0.01',
            'date' => 'required|date',
            'description' => 'nullable|string|max:255',
        ]);

        // 2. Creamos la transacción
        $transaction = Transaction::create([
            'user_id' => Auth::id(),
            'account_id' => $request->account_id,
            'category_id' => $request->category_id,
            'amount' => $request->amount,
            'date' => $request->date,
            'description' => $request->description,
        ]);

        // 3. ACTUALIZAR EL SALDO DE LA CUENTA
        // Buscamos la cuenta y la categoría
        $account = Account::find($request->account_id);
        $category = Category::find($request->category_id);

        // Si la categoría es de GASTO (expense), restamos. Si es INGRESO (income), sumamos.
        if ($category->type === 'expense') {
            $account->balance -= $request->amount;
        } else {
            $account->balance += $request->amount;
        }

        $account->save(); // Guardamos el nuevo saldo

        // 4. Redirigimos al usuario
        return redirect()->route('transactions.index')->with('status', 'Movimiento registrado correctamente.');
    }

    public function index(Request $request)
    {
        // 1. Determinar qué mes y año mostrar (por defecto: hoy)
        $date = Carbon::now();
        if ($request->has('month') && $request->has('year')) {
            $date->setYear((int)$request->year)->setMonth((int)$request->month);
        }

        // 2. Calcular mes anterior y siguiente para los botones
        $prevDate = $date->copy()->subMonth();
        $nextDate = $date->copy()->addMonth();

        // 3. Obtener los movimientos de ese mes
        $transactions = Transaction::where('user_id', Auth::id())
            ->whereMonth('date', $date->month)
            ->whereYear('date', $date->year)
            ->orderBy('date', 'desc') // Los más recientes primero
            ->with(['category', 'account']) // Cargamos datos relacionados para que vaya rápido
            ->get();

        return view('transactions.index', compact('transactions', 'date', 'prevDate', 'nextDate'));
    }

    // Eliminar un movimiento y revertir el saldo
    public function destroy(Transaction $transaction)
    {
        // 1. Seguridad: Verificar que el movimiento pertenece al usuario
        if ($transaction->user_id !== Auth::id()) {
            abort(403, 'No tienes permiso para eliminar este movimiento.');
        }

        // 2. REVERTIR EL SALDO
        // Cargamos la cuenta asociada
        $account = $transaction->account;
        $type = $transaction->category->type;

        // Si era un GASTO (restó dinero), ahora lo SUMAMOS para devolverlo
        if ($type === 'expense') {
            $account->balance += $transaction->amount;
        } 
        // Si era un INGRESO (sumó dinero), ahora lo RESTAMOS para quitarlo
        else {
            $account->balance -= $transaction->amount;
        }
        
        $account->save(); // Guardamos el saldo corregido

        // 3. Eliminar la transacción definitivamente
        $transaction->delete();

        return redirect()->route('transactions.index')
            ->with('status', 'Movimiento eliminado y saldo actualizado.');
    }
}