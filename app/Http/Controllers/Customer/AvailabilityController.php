<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\SalonSetting;
use App\Models\Service;
use App\Models\StylistAvailability;
use App\Models\StylistBlock;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AvailabilityController extends Controller
{
    public function slots(Request $request)
    {
        $settings = SalonSetting::firstOrFail();

        $validated = $request->validate([
            'service_id' => ['required', 'exists:services,id'],
            'date' => ['required', 'date'],
        ]);

        $service = Service::findOrFail($validated['service_id']);
        $date = Carbon::parse($validated['date']);
        $dayOfWeek = $date->dayOfWeek; // 0..6

        $interval = (int) $settings->slot_interval_minutes;

        $open = Carbon::parse($date->toDateString().' '.$settings->open_time);
        $close = Carbon::parse($date->toDateString().' '.$settings->close_time);

        $stylists = User::where('role', 'stylist')->pluck('id')->all();
        if (count($stylists) === 0) {
            return response()->json(['slots' => []]);
        }

        // Preload stylist weekly availability for that day
        $availabilityByStylist = StylistAvailability::whereIn('stylist_id', $stylists)
            ->where('day_of_week', $dayOfWeek)
            ->where('is_available', true)
            ->get()
            ->keyBy('stylist_id');

        $dayStart = $open->copy();
        $dayEnd = $close->copy();

        $blocks = StylistBlock::whereIn('stylist_id', $stylists)
            ->where(function ($q) use ($dayStart, $dayEnd) {
                $q->where('start_at', '<', $dayEnd)
                  ->where('end_at', '>', $dayStart);
            })
            ->get()
            ->groupBy('stylist_id');

        $approved = Appointment::whereIn('stylist_id', $stylists)
            ->where('status', 'approved')
            ->where(function ($q) use ($dayStart, $dayEnd) {
                $q->where('start_at', '<', $dayEnd)
                  ->where('end_at', '>', $dayStart);
            })
            ->get()
            ->groupBy('stylist_id');

        $slots = [];

        for ($t = $open->copy(); $t->addMinutes(0) && $t->lt($close); $t->addMinutes($interval)) {
            $start = $t->copy();
            $end = $start->copy()->addMinutes((int) $service->duration_minutes);

            if ($end->gt($close)) {
                break;
            }

            $anyAvailable = false;

            foreach ($stylists as $stylistId) {
                $avail = $availabilityByStylist->get($stylistId);
                if (!$avail) {
                    continue;
                }

                $availStart = Carbon::parse($date->toDateString().' '.$avail->start_time);
                $availEnd = Carbon::parse($date->toDateString().' '.$avail->end_time);

                if ($start->lt($availStart) || $end->gt($availEnd)) {
                    continue;
                }

                $stylistBlocks = $blocks->get($stylistId, collect());
                $blocked = $stylistBlocks->contains(function ($b) use ($start, $end) {
                    return $b->start_at < $end && $b->end_at > $start;
                });
                if ($blocked) continue;

                $stylistAppts = $approved->get($stylistId, collect());
                $conflict = $stylistAppts->contains(function ($a) use ($start, $end) {
                    return $a->start_at < $end && $a->end_at > $start;
                });
                if ($conflict) continue;

                $anyAvailable = true;
                break;
            }

            if ($anyAvailable) {
                $slots[] = $start->format('H:i');
            }
        }

        return response()->json(['slots' => $slots]);
    }
}