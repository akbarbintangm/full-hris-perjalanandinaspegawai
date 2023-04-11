<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public $apiBaseUrl;

    public function __construct()
    {
        $this->apiBaseUrl = rtrim(env('API_BASE_URL'), '/');
        $this->loginEndPoint = implode('/', [$this->apiBaseUrl, 'auth', 'login']);
        $this->locationEndPoint = implode('/', [$this->apiBaseUrl, 'master', 'lokasi', 'list']);
        $this->locationFromEndPoint = implode('/', [$this->apiBaseUrl, 'master', 'lokasi']);
        $this->employeeEndPoint = implode('/', [$this->apiBaseUrl, 'master', 'pegawai', 'list']);
        $this->employeeFromEndPoint = implode('/', [$this->apiBaseUrl, 'master', 'pegawai']);
        $this->servicesEndPoint = implode('/', [$this->apiBaseUrl, 'trx', 'perdin', 'list']);
        $this->servicesFormEndPoint = implode('/', [$this->apiBaseUrl, 'trx', 'perdin']);
    }

}
