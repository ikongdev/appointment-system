<?php

namespace App\Http\Controllers\Stylist;

use App\Http\Controllers\Controller;
use App\Models\StylistAvailability;
use Illuminate\Http\Request;

class AvailabilityController extends Controller
{
    public function edit(Request $request)
    {
        $stylistId = $request->user()->id;

        $availabilities = StylistAvailability::where('stylist_id', $stylistId)
            ->get()
            ->keyBy('day_of_week');

        return view('stylist.availability.edit', compact('availabilities'));
    }

    public function update(Request $request)
    {
        $stylistId = $request->user()->id;

        foreach ($request->input('days', []) as $day => $data) {
            StylistAvailability::updateOrCreate(
                [
                    'stylist_id' => $stylistId,
                    'day_of_week' => $day,
                ],
                [
                    'is_available' => isset($data['enabled']),
                    'start_time' => $data['start'] ?? '09:00',
                    'end_time' => $data['end'] ?? '18:00',
                ]
            );
        }

        return back()->with('success', 'Availability updated.');
    }
}