<?php

namespace App\Http\Controllers\Autentikasi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    Public Function Login()
    {
        return view('Autentikasi.login');
    }
}
