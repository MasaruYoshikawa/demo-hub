<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {

        //Information

        //Invited Group

        //Latest Demo

        return view('demo.index', compact('demos'));

    }
}
