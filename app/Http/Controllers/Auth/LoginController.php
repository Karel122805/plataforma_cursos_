<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use App\Role;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Campo que se usará para iniciar sesión.
     *
     * @return string
     */
    public function username()
    {
        return 'clave';
    }

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    /**
     * Sobreescribir metodo logout para cerrar sesion
     * y ubicar al usuario en la vista login.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout()
    {
        auth()->logout();
        session()->flush();

        return redirect('/login');
    }

    /**
     * Redireccion despues de iniciar sesion
     * segun el rol del usuario.
     *
     * @return string
     */
    public function redirectPath()
    {
        if (auth()->user()->role_id == Role::ESTUDIANTE) {
            return '/courses/registered_courses';
        }

        if (auth()->user()->role_id == Role::PROFESOR) {
            return '/teacher/courses/assigned';
        }

        if (auth()->user()->role_id == Role::ADMINISTRADOR) {
            return '/admin/inicio';
        }
    }
}