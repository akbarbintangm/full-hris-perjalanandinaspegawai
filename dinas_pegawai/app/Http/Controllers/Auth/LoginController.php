<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Auth\TokenizedApiGuard;
use App\Http\Controllers\Controller;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class LoginController extends Controller
{
    public function index()
    {
        return view('auth.login');
    }

    /* public function login(Request $request)
    {
        $credentials = $request->only('username', 'password');

        $client = new Client([
            'base_uri' => 'http://libra.akhdani.net:54125/',
        ]);

        $response = $client->post('api/auth/login', [
            'form_params' => $credentials,
        ]);

        $data = json_decode($response->getBody(), true);
        $token = $data['token'];
        $request->session()->put('api_token', $token);

        if (Auth::guard('api')->attempt(['api_token' => $token])) {
            return redirect()->route('home');
        } else {
            return redirect()->route('auth-login')->with(['warning' => 'Username atau Password Anda Salah!']);
        }
    } */
    /* public function login(Request $request)
    {
        $credentials = $request->only('username', 'password');
        $response = Http::asForm()->post('http://libra.akhdani.net:54125/api/auth/login', $credentials);
        if ($response) {
            $data = $response->json();
            $token = $data['token'];
            // Auth::guard('api')->setToken($token);
            $guard = new TokenizedApiGuard('api', $request);
            $guard->setToken($token);
            // if (Auth::guard('api')->check()) {
            if ($guard->check()) {
                return redirect()->route('home');
            }
            $credentials = $request->only('username', 'password');
            if (Auth::guard('api')->attempt($credentials)) {
                return redirect()->route('home');
            }
        }
        return redirect()->back()->withInput()->withErrors(['message' => 'Invalid credentials'])->with(['warning' => 'Username atau Password Anda Salah!']);
    } */

    public function login(Request $request)
    {
        $client = new Client(['base_uri' => 'http://libra.akhdani.net:54125/api/']);
        $response = $client->post('auth/login', [
            'form_params' => [
                'username' => $request->input('username'),
                'password' => $request->input('password')
            ]
        ]);
        $data = json_decode((string) $response->getBody(), true);
        if ($response->withStatus(200)) {
            //Auth::loginUsingId($data['id']);
            //Auth::setUser($data);
            Auth::attempt($data);
            return redirect()->route('home');
            //return response()->json($data);
        } elseif($response->withStatus(400)) {
            return redirect()->route('auth-login')->with(['warning' => 'Username atau Password Anda Salah!']);
        }
    }

}
