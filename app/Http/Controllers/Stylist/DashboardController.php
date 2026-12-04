<?php

namespace App\Http\Controllers\Stylist;

use App\Http\Controllers\Controller;
use App\Models\Appointment;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();
        $stylistId = auth()->id();

        $todaySchedule = Appointment::with(['service', 'customer'])
            ->where('stylist_id', $stylistId)
            ->whereDate('start_at', $today)
            ->orderBy('start_at')
            ->get();

        $nextAppointment = Appointment::with(['service', 'customer'])
            ->where('stylist_id', $stylistId)
            ->whereIn('status', ['approved'])
            ->where('start_at', '>=', now())
            ->orderBy('start_at')
            ->first();

        $upcomingCount = Appointment::where('stylist_id', $stylistId)
            ->whereIn('status', ['approved'])
            ->where('start_at', '>=', now())
            ->count();

        return view('stylist.dashboard', compact('todaySchedule', 'nextAppointment', 'upcomingCount'));
    }
}