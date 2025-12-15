<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Investment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InvestmentController extends Controller
{
    public function index()
    {
        // 1. Cargamos las inversiones
        $investments = Investment::where('user_id', Auth::id())
            ->with('account')
            ->orderBy('date', 'desc')
            ->get();

        $accounts = Account::where('user_id', Auth::id())->get();

        // 2. Totales Generales
        $totalInvested = $investments->sum('invested_amount');
        $totalValue = $investments->sum('current_value');
        $totalProfit = $totalValue - $totalInvested;
        $totalRoi = $totalInvested > 0 ? ($totalProfit / $totalInvested) * 100 : 0;

        // 3. CÁLCULO DE DISTRIBUCIÓN (NUEVO)
        // Filtramos la colección en memoria para sumar por tipo
        $variableValue = $investments->where('type', 'variable')->sum('current_value');
        $fixedValue = $investments->where('type', 'fixed')->sum('current_value');

        // Calculamos porcentajes (evitando dividir por cero)
        $variablePct = $totalValue > 0 ? round(($variableValue / $totalValue) * 100, 1) : 0;
        $fixedPct = $totalValue > 0 ? round(($fixedValue / $totalValue) * 100, 1) : 0;

        return view('investments.index', compact(
            'investments', 'accounts', 
            'totalInvested', 'totalValue', 'totalProfit', 'totalRoi',
            'variablePct', 'fixedPct', 'variableValue', 'fixedValue' // <--- Pasamos los nuevos datos
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'invested_amount' => 'required|numeric|min:0',
            'date' => 'required|date',
            'account_id' => 'nullable|exists:accounts,id',
            'type' => 'required|in:variable,fixed',
        ]);

        Investment::create([
            'user_id' => Auth::id(),
            'account_id' => $request->account_id,
            'name' => $request->name,
            'ticker' => $request->ticker,
            'type' => $request->type,
            'invested_amount' => $request->invested_amount,
            'current_value' => $request->invested_amount, // Al inicio vale lo mismo
            'date' => $request->date,
        ]);

        // AUTOMATIZACIÓN: Actualizamos el saldo de la cuenta padre
        if ($request->account_id) {
            $this->updateParentAccountBalance($request->account_id);
        }

        return redirect()->back()->with('status', 'Fondo añadido y saldo de cuenta actualizado.');
    }

    public function updateValue(Request $request, Investment $investment)
    {
        if ($investment->user_id !== Auth::id()) abort(403);

        $request->validate(['current_value' => 'required|numeric']);
        
        $investment->update(['current_value' => $request->current_value]);

        // AUTOMATIZACIÓN: Si cambia el valor del fondo, cambia el saldo de la cuenta
        if ($investment->account_id) {
            $this->updateParentAccountBalance($investment->account_id);
        }

        return redirect()->back()->with('status', 'Valor actualizado.');
    }
    
    public function destroy(Investment $investment)
    {
        if ($investment->user_id !== Auth::id()) abort(403);
        
        $accountId = $investment->account_id; // Guardamos el ID antes de borrar
        
        $investment->delete();

        // AUTOMATIZACIÓN: Si borramos un fondo, restamos su valor de la cuenta
        if ($accountId) {
            $this->updateParentAccountBalance($accountId);
        }

        return redirect()->back()->with('status', 'Inversión eliminada.');
    }

    // --- FUNCIÓN PRIVADA MÁGICA ---
    // Recalcula el saldo de una cuenta sumando todas sus inversiones
    private function updateParentAccountBalance($accountId)
    {
        $account = Account::find($accountId);
        if ($account) {
            // El saldo de la cuenta será la suma del VALOR ACTUAL de sus inversiones
            $account->balance = $account->investments()->sum('current_value');
            $account->save();
        }
    }
}