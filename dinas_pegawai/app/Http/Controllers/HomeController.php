<?php

namespace App\Http\Controllers;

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

class HomeController extends Controller
{
    public function index()
    {
        if (Session::has('token')) {
        } else {
            return redirect()->route('auth-login')->with(['warning' => 'Anda harus Login terlebih dahulu.']);
        }

        return view('home');
    }
}
