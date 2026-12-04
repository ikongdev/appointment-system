<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\SalonSetting;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function create()
    {
        $settings = SalonSetting::firstOrFail();
        $services = Service::where('is_active', true)->orderBy('category')->orderBy('name')->get();

        return view('customer.book.create', compact('settings', 'services'));
    }

    public function store(Request $request)
    {
        $settings = SalonSetting::firstOrFail();

        $validated = $request->validate([
            'service_id' => ['required', 'exists:services,id'],
            'date' => ['required', 'date'],
            'time' => ['required', 'date_format:H:i'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $start = Carbon::parse($validated['date'] . ' ' . $validated['time']);

        $dayKey = strtolower($start->format('D'));
        $map = ['sun'=>'sun','mon'=>'mon','tue'=>'tue','wed'=>'wed','thu'=>'thu','fri'=>'fri','sat'=>'sat'];
        $day = $map[$dayKey] ?? null;

        if (!$day || !in_array($day, $settings->open_days, true)) {
            return back()->withErrors(['date' => 'Selected day is not available.'])->withInput();
        }

        $open = Carbon::parse($start->toDateString().' '.$settings->open_time);
        $close = Carbon::parse($start->toDateString().' '.$settings->close_time);

        if ($start->lt($open) || $start->gte($close)) {
            return back()->withErrors(['time' => 'Selected time is outside salon hours.'])->withInput();
        }

        $interval = (int) $settings->slot_interval_minutes;
        if (($start->minute % $interval) !== 0) {
            return back()->withErrors(['time' => "Time must be in {$interval}-minute intervals."])->withInput();
        }

        $service = Service::findOrFail($validated['service_id']);
        $end = (clone $start)->addMinutes((int) $service->duration_minutes);

        if ($end->gt($close)) {
            return back()->withErrors(['time' => 'Service end time goes beyond closing time.'])->withInput();
        }

        Appointment::create([
            'customer_id' => $request->user()->id,
            'service_id' => $service->id,
            'start_at' => $start,
            'end_at' => $end,
            'status' => 'pending',
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('customer.appointments.index')->with('success', 'Booking submitted! Status: Pending');
    }
}