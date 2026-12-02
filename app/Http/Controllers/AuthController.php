<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'identity' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $identity = trim($request->input('identity'));

$user = User::where('login', $identity)
            ->orWhere('email', $identity)
            ->orWhere('phone', $identity)
            ->first();

if ($user && Hash::check($request->input('password'), $user->password)) {
    Auth::login($user);
    $request->session()->regenerate();
    return redirect('/catalog');
}

        return back()->withErrors([
            'identity' => 'Неверный логин, телефон, email или пароль',
        ])->onlyInput('identity');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'login' => ['required', 'string', 'unique:users,login'],
            'last_name' => ['required', 'string'],
            'first_name' => ['required', 'string'],
            'middle_name' => ['nullable', 'string'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = User::create([
            'login' => trim($data['login']),
            'last_name' => trim($data['last_name']),
            'first_name' => trim($data['first_name']),
            'middle_name' => $data['middle_name'] ? trim($data['middle_name']) : null,
            'password' => Hash::make($data['password']),
            'role' => 'user',
        ]);

        Auth::login($user);
        return redirect('/catalog');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/catalog');
    }

    public function showReset()
{
    return view('auth.reset-password');
}

public function resetPassword(Request $request)
{
    $request->validate([
        'login'     => ['required', 'string'],
        'last_name' => ['required', 'string'],
        'password'  => ['required', 'string', 'min:6', 'confirmed'],
    ]);

    $user = User::where('login', $request->login)
                ->where('last_name', $request->last_name)
                ->first();

    if (!$user) {
        return back()->withErrors(['login' => 'Пользователь не найден']);
    }

    $user->update(['password' => Hash::make($request->password)]);

    return redirect()->route('login')->with('success', 'Пароль успешно изменен');
}
}