<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class SimpleAuthController extends Controller
{
    public function showLogin()
    {
        if (session()->has('authenticated')) {
            return redirect()->route('resume.edit');
        }
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required|min:8',
        ]);

        // Check credentials from database
        $user = User::where('email', $request->username)
                    ->orWhere('name', $request->username)
                    ->first();

        if ($user && \Hash::check($request->password, $user->password)) {
            session(['authenticated' => true, 'user_id' => $user->id]);
            return redirect()->route('resume.edit');
        }

        return back()->withErrors([
            'username' => 'Invalid username or password.',
        ])->withInput();
    }

    public function logout()
    {
        session()->forget('authenticated');
        return redirect()->route('login')->with('success', "You've been logged out 💫");
    }
}
