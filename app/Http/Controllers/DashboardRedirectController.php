<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardRedirectController extends Controller
{
    public function __invoke(Request $request)
    {
        $role = $request->user()->role;

        return match ($role) {
            'admin' => redirect()->route('admin.dashboard'),
            'stylist' => redirect()->route('stylist.dashboard'),
            default => redirect()->route('customer.dashboard'), // customer
        };
    }
}
