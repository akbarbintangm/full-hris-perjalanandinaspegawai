<?php

namespace App\Providers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\ServiceProvider;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Auth\EloquentUserProvider;

class ApiUserProvider extends EloquentUserProvider
{
    private $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function retrieveByCredentials(array $credentials)
    {
        $response = Http::post('http://libra.akhdani.net:54125/api/auth/login', $credentials);

        if ($response->status() === 200) {
            $data = $response->json();
            $user = new \stdClass();
            $user->id = $data['id'];
            $user->name = $data['nama'];
            $user->email = $data['email'];
            return $user;
        } else {
            return null;
        }
    }

    public function validateCredentials(Authenticatable $user, array $credentials)
    {
        return $credentials['password'] === $user->password;
    }
}
