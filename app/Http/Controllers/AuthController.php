<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash; // Import the Hash facade for password hashing
use App\Models\User; // Import the User model

class AuthController extends Controller
{
    /**
     * Display the login view.
     *
     * @return \Illuminate\View\View
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(Request $request)
    {
        // Validate the incoming login request data.
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'], // Added 'string' for clarity
            'password' => ['required', 'string'], // Added 'string' for clarity
        ]);

        // Attempt to authenticate the user using the provided credentials.
        if (Auth::attempt($credentials)) {
            // Regenerate the session ID to prevent session fixation attacks.
            $request->session()->regenerate();

            // Redirect the user to their intended URL or the dashboard if no intended URL is set.
            return redirect()->intended(route('dashboard'))->with('success', '¡Bienvenido de nuevo!');
        }

        // If authentication fails, redirect back with an error message for the email field.
        return back()->withErrors([
            'email' => 'Las credenciales proporcionadas no coinciden con nuestros registros.',
        ])->onlyInput('email'); // Keep the email input value in the form.
    }

    /**
     * Log the user out of the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        // Log out the currently authenticated user.
        Auth::logout();

        // Invalidate the current session.
        $request->session()->invalidate();

        // Regenerate the CSRF token to prevent token reuse.
        $request->session()->regenerateToken();

        // Redirect the user to the login page with a success message.
        return redirect()->route('login')->with('success', 'Has cerrado sesión correctamente.');
    }

    /**
     * Display the registration view.
     *
     * @return \Illuminate\View\View
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function register(Request $request)
    {
        // Validate the incoming registration request data.
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email', // Added 'string' and 'max:255'
            'password' => 'required|string|min:6|confirmed', // Added 'string'
            'rol' => 'required|in:admin,lavador', // Ensure 'rol' is one of the allowed values
        ]);

        // Create a new user record in the database.
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Use Hash::make() for secure password hashing
            'rol' => $request->rol,
        ]);

        // Automatically log in the newly registered user.
        Auth::login($user);

        // Redirect the user to the dashboard with a success message.
        return redirect()->route('dashboard')->with('success', '¡Registro exitoso! Bienvenido.');
    }
}

