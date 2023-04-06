<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use GuzzleHttp\Client;

class LoginController extends Controller
{
    /* public function index()
    {
        return view('auth/login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);
        $client = new Client();
        $response = $client->request('POST', 'http://libra.akhdani.net:54125/api/auth/login/', [
            'form_params' => [
                'username' => $request->input('username'),
                'password' => $request->input('password')
            ]
        ]);
        $responseReply = json_decode($response->getBody(), true);
        $body = $response->getBody()->getContents();
        if ($responseReply) {
            $data = json_decode($body, true);
            $token = $data['data']['token'];
            session(['token' => $token]);
            return redirect()->route('dashboard');
        } else {
            return redirect()->route('auth-login')->with('danger', 'Username atau Password salah!');
        }
    }

    public function logout()
    {
        session()->forget('token');
        return redirect()
            ->route('auth-login')
            ->with('success', 'Terima kasih telah menggunakan aplikasi ini!');
    } */

    public function index()
    {
        if (Session::has('token')) {
            return redirect()->route('dashboard');
        }

        return view('auth/login');
    }

    public function login(Request $request)
    {
        $client = new Client([
            'base_uri' => $this->apiBaseUrl,
            'timeout' => 5,
            'headers' => [
                'Accept' => 'application/json',
            ],
        ]);
        try {
            $response = $client->request('POST', 'http://libra.akhdani.net:54125/api/auth/login', [
                'form_params' => [
                    'username' => $request['username'],
                    'password' => $request['password'],
                ],
            ]);
            $data = json_decode($response->getBody(), true);
            Session::put('token', $data['token']);
            Session::put('username', $data['username']);
            Session::put('name', $data['nama']);
            Session::put('email', $data['email']);
            Session::put('id', $data['id']);
            // return $response;
            return redirect()->route('dashboard');
        } catch (\GuzzleHttp\Exception\BadResponseException $e) {
            if ($e->getResponse()->getStatusCode() == 401) {
                return redirect()->back()->withErrors(['error' => 'Invalid username or password']);
            }

            return redirect()->back()->withErrors(['error' => 'Unable to login. Please try again later.']);
        }
    }

    public function logout()
    {
        Session::forget('token');
        Session::flush();

        return redirect()->route('auth-login');
    }
}
