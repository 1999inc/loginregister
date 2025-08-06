<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Rule;
use App\Models\User;

class UserController extends Controller
{

    public function login(Request $request) {
        $incomingFields = $request->validate([
            'username' => 'required|min:3|max:50',
            'email' => 'required|email|max:255',
            'password' => 'required|min:6|max:100'
        ]);
        if (auth()->attempt([
            'username' => $incomingFields['username'],
            'email' => $incomingFields['email'],
            'password' => $incomingFields['password']
        ])) {
            $request->session()->regenerate();
            return redirect('/');
        }
    }
    public function logout() {
        auth()->logout();
        return redirect('/');
    }

    public function register (Request $request) {    
        $incomingFields = $request->validate([
            'username' => 'required|min:3|max:50|unique:users,username',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|min:6|max:100',
            'confirmPassword' => 'required|same:password'
        ]);

        $incomingFields['password'] = bcrypt($incomingFields['password']);
        $user = User::create([
            'username' => $incomingFields['username'],
            'email' => $incomingFields['email'],
            'password' => $incomingFields['password']
        ]);
        auth()->login($user);
        return redirect('/');
    }
}
