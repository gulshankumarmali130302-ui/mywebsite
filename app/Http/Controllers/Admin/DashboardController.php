<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Gallery;
use App\Models\Contact;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'products' => Product::count(),
            'gallery'  => Gallery::count(),
            'inquiries'=> Contact::count(),
            'exportMarkets' => 3, // static value (jab tak table nahi hai)
        ];

        return view('dashboard', compact('data'));
    }
}