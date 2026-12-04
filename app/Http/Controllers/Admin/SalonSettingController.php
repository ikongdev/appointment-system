<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SalonSetting;
use Illuminate\Http\Request;

class SalonSettingController extends Controller
{
    public function edit()
    {
        $settings = SalonSetting::first();

        if (!$settings) {
            $settings = SalonSetting::create([
                'open_days' => ['mon','tue','wed','thu','fri','sat'],
                'open_time' => '10:00',
                'close_time' => '20:00',
                'slot_interval_minutes' => 30,
                'cancel_cutoff_minutes' => 60,
            ]);
        }

        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'open_days' => ['required', 'array', 'min:1'],
            'open_days.*' => ['in:sun,mon,tue,wed,thu,fri,sat'],
            'open_time' => ['required', 'date_format:H:i'],
            'close_time' => ['required', 'date_format:H:i'],
            'slot_interval_minutes' => ['required', 'in:15,30'],
            'cancel_cutoff_minutes' => ['required', 'integer', 'min:0', 'max:1440'],
        ]);

        $settings = SalonSetting::firstOrFail();
        $settings->update($validated);

        return redirect()->route('admin.settings.edit')->with('success', 'Settings saved!');
    }
}