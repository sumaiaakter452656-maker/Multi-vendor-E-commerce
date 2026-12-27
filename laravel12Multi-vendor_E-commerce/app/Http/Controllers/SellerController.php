<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SellerController extends Controller
{
    public function create()
    {
        return view('sell');
    }

    public function store(Request $request)
    {
        // Validate seller application
        $validated = $request->validate([
            'store_name' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
        ]);

        return back()->with('success', 'Seller application submitted successfully!');
    }
}