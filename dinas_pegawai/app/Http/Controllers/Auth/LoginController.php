<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function index()
    {
        return view('auth/login');
    }

    /* public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);
        $response = Http::asForm()->post($this->loginEndPoint, [
            'username' => $request->input('username'),
            'password' => $request->input('password')
        ]);
        // $token = json_decode((string) $response->getBody(), true)['token'];
        $token = $response['token'];
        session(['token' => $token]);
        return redirect()->route('dashboard');
    }

    public function logout()
    {
        session()->forget('token');
        return redirect()
            ->route('auth-login')
            ->with('success', 'Terima kasih telah menggunakan aplikasi ini!');
    }
    */

    /* public function login(Request $request, Redirector $redirect)
    {
        $credentials = $request->validate([
            'username' => ['required'],
            'password' => ['required'],
        ]);
        $user = User::attemptLogin($credentials['username'], $credentials['password']);
        if ($user) {
            Auth::login($user);
            return redirect()->route('dashboard');
        } else {
            return redirect()->route('auth-login')->with('danger', 'Username atau Password salah!');
        }
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('auth-login')->with('success', 'Terima kasih telah menggunakan aplikasi ini!');
    } */
}
