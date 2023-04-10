<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\View;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Exception\ClientException;

class LoginController extends Controller
{
    public function index()
    {
        if (Session::has('token')) {
            return redirect()->route('dashboard')->with(['info' => 'Selamat datang di Aplikasi PerDin! Mulai Mendata Jadwal Perdinasan skuy!']);
        } else {
            return view('auth/login')->with(['warning' => 'Anda harus Login terlebih dahulu.']);
        }

        return view('auth/login')->with(['info' => 'Selamat datang di Aplikasi PerDin!']);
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
            return redirect()->route('dashboard');
        } catch (ClientException $e) {
            $response = $e->getResponse();
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 400 && $statusCode < 500) {
                $body = json_decode($response->getBody(), true);
                $errorCode = $body['errorcode'];
                $errorMessage = $body['message'];
                $details = $body['details'];
                return redirect()->back()->with(['danger' => $body['message']]);
            }
        } catch (\Exception $e) {

        }
    }

    public function logout()
    {
        Session::forget('token');
        Session::flush();

        return redirect()->route('auth-login')->with(['info' => 'Terima Kasih telah menggunakan Aplikasi PerDin!']);
    }
}
