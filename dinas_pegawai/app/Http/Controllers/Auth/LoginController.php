<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    private $apiBaseUrl;
    private $loginEndPoint;

    public function __construct()
    {
        $this->apiBaseUrl = rtrim(env('API_BASE_URL'), '/');
        $this->loginEndPoint = implode('/', [$this->apiBaseUrl, 'auth', 'login']);
    }

    public function index()
    {
        return view('auth/login');
    }

    public function login(Request $request)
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
        dd(session(['token' => $token]));
        //return $response;
        // return redirect()->route('dashboard');
    }

    public function logout()
    {
        session()->forget('token');
        return redirect()
            ->route('auth-login')
            ->with('success', 'Terima kasih telah menggunakan aplikasi ini!');
    }
}
