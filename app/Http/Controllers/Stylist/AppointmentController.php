<?php

namespace App\Http\Controllers\Stylist;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $appointments = Appointment::with(['service', 'customer'])
            ->where('stylist_id', $request->user()->id)
            ->orderBy('start_at')
            ->paginate(10);

        return view('stylist.appointments.index', compact('appointments'));
    }

    public function complete(Request $request, Appointment $appointment)
    {
        if ($appointment->stylist_id !== $request->user()->id) {
            abort(403);
        }

        if ($appointment->status !== 'approved') {
            return back()->withErrors(['action' => 'Only approved appointments can be completed.']);
        }

        $appointment->update(['status' => 'completed']);

        return back()->with('success', 'Appointment marked as completed.');
    }

    public function cancel(Request $request, Appointment $appointment)
    {
        if ($appointment->stylist_id !== $request->user()->id) {
            abort(403);
        }

        if (!in_array($appointment->status, ['approved'], true)) {
            return back()->withErrors(['action' => 'Only approved appointments can be cancelled.']);
        }

        $appointment->update(['status' => 'cancelled']);

        return back()->with('success', 'Appointment cancelled.');
    }
}