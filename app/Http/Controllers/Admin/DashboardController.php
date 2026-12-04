<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();

        $todayAppointments = Appointment::with(['service', 'customer', 'stylist'])
            ->whereDate('start_at', $today)
            ->orderBy('start_at')
            ->get();

        $pendingCount = Appointment::where('status', 'pending')->count();
        $todayApprovedCount = Appointment::whereDate('start_at', $today)->where('status', 'approved')->count();
        $todayCompletedCount = Appointment::whereDate('start_at', $today)->where('status', 'completed')->count();
        $todayCancelledCount = Appointment::whereDate('start_at', $today)->where('status', 'cancelled')->count();

        return view('admin.dashboard', compact(
            'todayAppointments',
            'pendingCount',
            'todayApprovedCount',
            'todayCompletedCount',
            'todayCancelledCount'
        ));
    }
}