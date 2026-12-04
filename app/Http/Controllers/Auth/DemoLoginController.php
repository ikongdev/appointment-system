<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoLoginController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $customer = User::create([
            'name' => 'Demo Customer',
            'email' => 'demo-' . Str::uuid() . '@example.com',
            'password' => Hash::make(Str::random(64)),
            'role' => 'customer',
        ]);

        Auth::guard('web')->login($customer);
        $request->session()->regenerate();

        return redirect()->route('customer.book.create');
    }
}
