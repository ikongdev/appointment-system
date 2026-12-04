<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\SalonSetting;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\StylistAvailability;
use App\Models\StylistBlock;
use Carbon\Carbon;


class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Appointment::with(['service', 'customer', 'stylist'])
            ->orderByDesc('start_at');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $appointments = Appointment::with([
            'customer',
            'service',
            'stylist',
        ])
        ->orderBy('start_at', 'desc')
        ->get();


        $stylists = User::where('role', 'stylist')->orderBy('name')->get();

        return view('admin.appointments.index', compact('appointments', 'stylists'));
    }

    public function approve(Request $request, Appointment $appointment)
    {
        if ($appointment->status !== 'pending') {
            return back()->withErrors(['approve' => 'Only pending appointments can be approved.']);
        }

        $validated = $request->validate([
            'stylist_id' => ['required', 'exists:users,id'],
        ]);

        $stylist = User::findOrFail($validated['stylist_id']);

        if ($stylist->role !== 'stylist') {
            return back()->withErrors(['approve' => 'Selected user is not a stylist.']);
        }

        $start = Carbon::parse($appointment->start_at);
        $end = Carbon::parse($appointment->end_at);

        
        $dayOfWeek = $start->dayOfWeek;

        $availability = StylistAvailability::where('stylist_id', $stylist->id)
            ->where('day_of_week', $dayOfWeek)
            ->where('is_available', true)
            ->first();

        if (!$availability) {
            return back()->withErrors(['approve' => 'Stylist is not available on this day.']);
        }

        $availStart = Carbon::parse($start->toDateString() . ' ' . $availability->start_time);
        $availEnd = Carbon::parse($start->toDateString() . ' ' . $availability->end_time);

        if ($start->lt($availStart) || $end->gt($availEnd)) {
            return back()->withErrors(['approve' => 'Appointment is outside stylist working hours.']);
        }

        $hasBlock = StylistBlock::where('stylist_id', $stylist->id)
            ->where(function ($q) use ($start, $end) {
                $q->where('start_at', '<', $end)
                ->where('end_at', '>', $start);
            })
            ->exists();

        if ($hasBlock) {
            return back()->withErrors(['approve' => 'Stylist is on leave or blocked during this time.']);
        }

        //CHECK APPOINTMENT OVERLAP
        $hasConflict = Appointment::where('stylist_id', $stylist->id)
            ->where('status', 'approved')
            ->where(function ($q) use ($start, $end) {
                $q->where('start_at', '<', $end)
                ->where('end_at', '>', $start);
            })
            ->exists();

        if ($hasConflict) {
            return back()->withErrors(['approve' => 'Stylist already has an appointment at this time.']);
        }

        $appointment->update([
            'stylist_id' => $stylist->id,
            'status' => 'approved',
            'approved_by' => $request->user()->id,
        ]);

        return back()->with('success', 'Appointment approved and stylist assigned.');
    }
}