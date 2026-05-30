<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    // CRIAR USUÁRIOS CLIENTES

    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'            => ['required', 'string', 'max:255'],
            'cpf'             => ['required', 'string', 'max:14', 'unique:users'],
            'rg'              => ['nullable', 'string', 'max:20'],
            'data_nascimento' => ['required', 'date'],
            'telefone'        => ['nullable', 'string', 'max:20'],
            'email'           => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password'        => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name'            => $request->name,
            'cpf'             => $request->cpf,
            'rg'              => $request->rg,
            'data_nascimento' => $request->data_nascimento,
            'telefone'        => $request->telefone,
            'email'           => $request->email,
            'password'        => Hash::make($request->password),
            'id_nivel_acesso' => 2,
        ]);

        event(new Registered($user));
        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }


    // CRIAR USUARIOS ADMIN
    public function createAdmin(): View
    {
        $niveis = \App\Models\NivelAcesso::all();
        return view('admin.criar_usuarios', compact('niveis'));
    }

    public function storeAdmin(Request $request): RedirectResponse
    {
        $request->validate([
            'name'            => ['required', 'string', 'max:255'],
            'cpf'             => ['required', 'string', 'max:14', 'unique:users'],
            'rg'              => ['nullable', 'string', 'max:20'],
            'data_nascimento' => ['required', 'date'],
            'telefone'        => ['nullable', 'string', 'max:20'],
            'email'           => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password'        => ['required', 'confirmed', 'min:8'],
            'id_nivel_acesso' => ['required', 'exists:niveis_acesso,id'],
        ]);

        User::create([
            'name'            => $request->name,
            'cpf'             => $request->cpf,
            'rg'              => $request->rg,
            'data_nascimento' => $request->data_nascimento,
            'telefone'        => $request->telefone,
            'email'           => $request->email,
            'password'        => Hash::make($request->password),
            'id_nivel_acesso' => $request->id_nivel_acesso,
        ]);

        return redirect()->route('usuarios.create')->with('sucesso', 'Usuário criado com sucesso!');
    }
}