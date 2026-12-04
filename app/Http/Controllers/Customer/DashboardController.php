<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Appointment;

class DashboardController extends Controller
{
    public function index()
    {
        $customerId = auth()->id();

        $upcoming = Appointment::with(['service', 'stylist'])
            ->where('customer_id', $customerId)
            ->whereIn('status', ['pending', 'approved'])
            ->where('start_at', '>=', now())
            ->orderBy('start_at')
            ->first();

        $pendingCount = Appointment::where('customer_id', $customerId)->where('status', 'pending')->count();
        $approvedCount = Appointment::where('customer_id', $customerId)->where('status', 'approved')->count();
        $completedCount = Appointment::where('customer_id', $customerId)->where('status', 'completed')->count();

        return view('customer.dashboard', compact('upcoming', 'pendingCount', 'approvedCount', 'completedCount'));
    }
}