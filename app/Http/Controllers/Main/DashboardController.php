<?php

namespace App\Http\Controllers\Main;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
     Public Function Index()
    {
        return view('Main.Dashboard');
    }
}
