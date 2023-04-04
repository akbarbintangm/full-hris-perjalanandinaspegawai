<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\Middleware\Authenticate;

class AuthenticateExcept extends Authenticate
{
    protected $except = [
        'auth-login', //Tambahkan route yang ingin dikecualikan dari middleware disini
    ];

    public function handle($request, Closure $next, ...$guards)
    {
        foreach ($this->except as $route) {
            if ($request->is($route)) {
                return $next($request);
            }
        }

        return parent::handle($request, $next, ...$guards);
    }
}
