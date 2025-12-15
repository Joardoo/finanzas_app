<?php

namespace App\Http\Controllers;

use App\Models\Account; // Importamos el modelo
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Para saber quién está logueado

class AccountController extends Controller
{
    // Método para mostrar la lista de cuentas
    public function index()
    {
        // 1. Obtenemos el usuario logueado
        $user = Auth::user();

        // 2. Pedimos a la BBDD SOLO las cuentas de este usuario
        // Gracias a la relación 'accounts()' que creamos en el modelo User
        $accounts = $user->accounts; 

        // 3. Retornamos la vista (pantalla) y le enviamos los datos
        return view('accounts.index', compact('accounts'));
    }
        // Muestra el formulario
    public function create()
    {
        return view('accounts.create');
    }

    // Recibe los datos del formulario y guarda la cuenta
    public function store(Request $request)
    {
        // 1. VALIDACIÓN (El filtro de seguridad)
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string',
            'balance' => 'required|numeric',
            'color' => 'nullable|string',
        ]);

        // 2. GUARDAR (Usando la relación para asignar el ID del usuario automáticamente)
        // Esto equivale a: "Crea una cuenta para ESTE usuario con estos datos"
        $request->user()->accounts()->create($validated);

        // 3. REDIRECCIONAR
        return redirect()->route('accounts.index');
    }
    public function destroy(Account $account)
    {
        // 1. Elimina la cuenta de la BD
        $account->delete();

        // 2. Redirige al listado con un mensaje
        return back()->with('success', 'La cuenta ha sido eliminada correctamente.');
    }
    // Muestra la vista con el formulario relleno
    public function edit(Account $account)
    {
        return view('accounts.edit', compact('account'));
    }
    // Recibe los datos nuevos y actualiza
    public function update(Request $request, Account $account)
    {
        // 1. Validamos igual que al crear
        $validated = $request->validate([
            'name' => 'required|max:255',
            'type' => 'required',     // 'bank' o 'credit'
            'balance' => 'required|numeric',
        ]);

        // 2. Actualizamos la cuenta con los datos validados
        $account->update($validated);

        // 3. Volvemos al listado
        return redirect()->route('accounts.index')->with('success', 'Cuenta actualizada correctamente.');
    }
}