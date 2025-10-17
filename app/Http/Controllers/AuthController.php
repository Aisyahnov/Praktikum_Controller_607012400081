<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('Login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        $users = [
            ['username' => 'aisyah', 'password' => '12345'],
            ['username' => 'admin', 'password' => 'admin123'],
        ];

        foreach ($users as $user) {
            if ($user['username'] === $request->username && $user['password'] === $request->password) {
                return redirect()->route('dashboard')->with('username', $user['username']);
            }
        }

        return redirect()->route('login.show')->with('error', 'Username atau Password salah!');
    }

    public function dashboard()
    {
        $username = session('username');
        if (!$username) {
            return redirect()->route('login.show')->with('error', 'Silakan login dulu!');
        }

        return view('Dashboard', compact('username'));
    }
}
