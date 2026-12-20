<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Înregistrare (spec 3.2), autentificare și deconectare (spec 3.3).
 */
class AuthController extends Controller
{
    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        // Regulile din tabelul de la spec 3.2. "bail" = la prima regulă încălcată
        // se afișează un singur mesaj pentru câmpul respectiv.
        $data = $request->validate([
            'username' => ['bail', 'required', 'string', 'min:3', 'max:20', 'regex:/^[A-Za-z0-9]+$/', 'unique:users,username'],
            'email' => ['bail', 'required', 'string', 'max:100', 'regex:/^[^@\s]+@[^@\s]+\.[^@\s.]+$/', 'unique:users,email'],
            'password' => ['bail', 'required', 'string', 'min:8', 'max:30', 'regex:/[A-Za-z]/', 'regex:/[0-9]/'],
            'password_confirmation' => ['bail', 'required', 'same:password'],
        ]);

        $user = User::create([
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => $data['password'], // transformată în hash de modelul User
            'locale' => app()->getLocale(),
        ]);

        // Spec 3.2: la crearea contului, utilizatorul primește categoriile predefinite din 3.6.
        Category::createDefaultsFor($user);

        // Spec 3.2: se deschide pagina Autentificare cu mesajul de confirmare (fără autentificare automată).
        return redirect()->route('login')->with('success', __('app.account_created'));
    }

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials)) {
            // Spec 3.3: mesajul nu precizează care dintre username și parolă este greșit.
            return back()
                ->withErrors(['login' => __('app.login_failed')])
                ->onlyInput('username');
        }

        $request->session()->regenerate();

        // Spec 3.10: dacă utilizatorul a ales o limbă înainte de autentificare, aceasta se salvează pe cont;
        // altfel se folosește limba salvată la ultima utilizare.
        $user = $request->user();
        if ($request->session()->has('locale')) {
            $user->update(['locale' => $request->session()->get('locale')]);
        } else {
            $request->session()->put('locale', $user->locale);
        }

        return redirect()->route('dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Spec 3.3: deconectarea deschide pagina Autentificare.
        return redirect()->route('login');
    }
}
