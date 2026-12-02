<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $orders = $user->orders()->with('items.variant.product')->get();

        return view('profile.index', compact('user', 'orders'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'login'       => ['required', 'string', 'unique:users,login,' . $user->id],
            'last_name'   => ['required', 'string'],
            'first_name'  => ['required', 'string'],
            'middle_name' => ['nullable', 'string'],
            'email'       => ['nullable', 'email'],
            'phone'       => ['nullable', 'string'],
        ]);

        $user->update($data);

        return back()->with('success', 'Данные сохранены');
    }

    public function updatePassword(Request $request)
{
    $request->validate([
        'current_password' => ['required', 'current_password'], // Проверяет старый пароль!
        'password'         => ['required', 'string', 'min:6', 'confirmed'],
    ], [
        'current_password.current_password' => 'Текущий пароль введен неверно',
    ]);

    Auth::user()->update([
        'password' => Hash::make($request->password),
    ]);

    return back()->with('success', 'Пароль обновлен');
}
    }
