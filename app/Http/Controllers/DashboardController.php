<?php

namespace App\Http\Controllers;

use App\Models\Watch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $watches = Watch::orderBy('price', 'desc')->get();
        return view('dashboard', compact('watches'));
    }
}