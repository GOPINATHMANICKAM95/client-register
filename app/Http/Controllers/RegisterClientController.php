<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RegisterClient;

class RegisterClientController extends Controller
{
    public function index()
    {
        $clients = RegisterClient::latest()->get();
        return view('register', compact('clients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|unique:register_client,email',
            'company_name' => 'required|string|max:255',
            'whatsapp_no'  => 'required|string|max:15',
        ]);

        RegisterClient::create($request->all());

        return redirect()->back()->with('success', 'Client registered successfully!');
    }
}
