<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\SalonSetting;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $appointments = Appointment::with('service')
            ->where('customer_id', $request->user()->id)
            ->orderByDesc('start_at')
            ->paginate(10);

        return view('customer.appointments.index', compact('appointments'));
    }

    public function cancel(Request $request, Appointment $appointment)
    {
        if ($appointment->customer_id !== $request->user()->id) {
            abort(403);
        }

        if ($appointment->status !== 'pending') {
            return back()->withErrors(['cancel' => 'You can only cancel pending appointments.']);
        }

        $settings = SalonSetting::firstOrFail();
        $cutoff = (int) $settings->cancel_cutoff_minutes;

        $minsBefore = now()->diffInMinutes($appointment->start_at, false);

        if ($minsBefore <= $cutoff) {
            return back()->withErrors(['cancel' => "Cancellation not allowed within {$cutoff} minutes of the appointment."]);
        }

        $appointment->update(['status' => 'cancelled']);

        return back()->with('success', 'Appointment cancelled.');
    }
}
