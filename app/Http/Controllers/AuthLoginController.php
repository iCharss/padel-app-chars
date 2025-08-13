<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthLoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }
    
    public function login(Request $request)
    {
        // Validar los datos de entrada
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = User::withTrashed()->where('email', $credentials['email'])->first();

        if ($user && $user->deleted_at) {
            return back()->withErrors([
                'email' => 'Usuario desactivado temporalmente.',
            ]);
        }

        // Intentar iniciar sesión con las credenciales
        if (Auth::attempt($credentials)) {
            // Si la autenticación es exitosa, redirigir al dashboard o a otra página
            return redirect()->intended('/admin');
        }

        // Si las credenciales no son correctas, redirigir de nuevo al formulario de inicio de sesión con un error
        return back()->withErrors([
            'email' => 'Las credenciales no coinciden con nuestros registros.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        return redirect('/admin');
    }
}
