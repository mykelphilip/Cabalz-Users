<?php

namespace App\Http\Controllers;


use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use PragmaRX\Google2FA\Google2FA;
use Illuminate\Support\Facades\Session;


class AuthController extends Controller
{
    //
     public function showLoginForm()
    {
        return view('auth.login');
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
       // 1️⃣ Log the incoming request (except password for security)
    Log::info('Registration attempt', [
        'name' => $request->name,
        'email' => $request->email,
        'role' => $request->role ?? 'user',
    ]);

    // 2️⃣ Validate the input
    $validatedData = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6|confirmed',
    ]);

    // 3️⃣ Log validated data
    Log::info('Validated registration data', [
        'name' => $validatedData['name'],
        'email' => $validatedData['email'],
    ]);

    // 4️⃣ Create the user
    $user = User::create([
        'name' => $validatedData['name'],
        'email' => $validatedData['email'],
        'password' => Hash::make($validatedData['password']),
        'role' => 'user', // fixed role for normal registration
        'balance' => 0,   // default balance
    ]);

    // 5️⃣ Optional: Log the created user
    Log::info('User created successfully', [
        'id' => $user->id,
        'email' => $user->email,
        'role' => $user->role,
    ]);

    // 6️⃣ Optionally login immediatelysss
    // Auth::login($user);

    return redirect('/login')->with('success', 'Account created successfully!');

    }

public function login(Request $request)
{
    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {
        $user = Auth::user();

        if ($user->two_factor_enabled) {
            // Store user ID in session for 2FA verification
            Session::put('2fa:user:id', $user->id);

            // Do NOT logout yet
            return redirect()->route('2fa.login');
        }

        return redirect()->intended('/dashboard');
    }

    return back()->withErrors(['email' => 'Invalid credentials']);
}


    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
}
