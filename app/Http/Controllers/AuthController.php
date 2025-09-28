<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Auth;
use Hash;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login(Request $request) {

        $validatedData = $request->validate([
            'email'=> ['required', 'email'],
            'password' => ['required']
        ]);

        if (Auth::attempt($validatedData, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('home'));
        }

        return back()->with('error', 'user.credentials');

    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function register(Request $request) {

        if (!isset($request->user_conditions)) {
            return redirect()->back()->with("error","user.conditions");
        }

        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password'=> ['required', 'confirmed', 'min:6'],
        ]);

        $user = User::create([
            'name' => $validatedData['name'],
            'email'=> $validatedData['email'],
            'role_id' => Role::where('name', 'user')->first()->id,
            'password'=> Hash::make($validatedData['password'])
        ]);

        Auth::login($user);

        return redirect()->route('post.index');
    }
}
