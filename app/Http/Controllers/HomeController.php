<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $ownedProducts = [];

        if (Auth::check()) {
            $ownedProducts = Auth::user()
                ->entitlements()
                ->pluck('product_id')
                ->toArray();
        }

        return view('home', compact('ownedProducts'));
    }
}