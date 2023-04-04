<?php

namespace App\Auth;

use Illuminate\Auth\GuardHelpers;
use Illuminate\Contracts\Auth\Guard;
use Illuminate\Http\Request;

class TokenizedApiGuard implements Guard
{
    use GuardHelpers;

    protected $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function validate(array $credentials = [])
    {
        $response = Http::post('http://libra.akhdani.net:54125/api/auth/login', $credentials);
        if ($response) {
            $data = $response->json();
            return $data['token'];
        }

        return false;
    }

    public function user()
    {
        if ($this->user) {
            return $this->user;
        }
        $token = $this->getTokenForRequest();
        if (!empty($token)) {
            $user = User::where('api_token', $token)->first();
            if ($user) {
                $this->setUser($user);
                return $user;
            }
        }

        return null;
    }

    public function getTokenForRequest()
    {
        $header = $this->request->header('Authorization');
        if (!empty($header)) {
            $matches = [];
            preg_match('/Bearer (.+)/', $header, $matches);
            if (count($matches) > 1) {
                return $matches[1];
            }
        }

        return $this->request->input('api_token');
    }

    public function attempt(array $credentials = [], $remember = false)
    {
        $token = $this->validate($credentials);
        if ($token) {
            $user = User::where('api_token', $token)->first();
            if ($user) {
                $this->setUser($user);
                return true;
            }
        }

        return false;
    }
}
