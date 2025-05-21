<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Illuminate\Http\Request;

class TnsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {

       return view('livewire.tns');

    }
}
