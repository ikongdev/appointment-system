<?php

namespace Database\Seeders;

use App\Models\SalonSetting;
use App\Models\StylistAvailability;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $this->call([
                UsersSeeder::class,
                ServicesSeeder::class,
            ]);

            $settings = SalonSetting::firstOrCreate([], [
                'open_days' => ['mon', 'tue', 'wed', 'thu', 'fri', 'sat'],
                'open_time' => '09:00',
                'close_time' => '18:00',
                'slot_interval_minutes' => 30,
                'cancel_cutoff_minutes' => 60,
            ]);

            $stylist = User::where('email', 'stylist@example.com')
                ->where('role', 'stylist')
                ->firstOrFail();

            $days = ['sun' => 0, 'mon' => 1, 'tue' => 2, 'wed' => 3, 'thu' => 4, 'fri' => 5, 'sat' => 6];

            foreach ($settings->open_days as $day) {
                StylistAvailability::firstOrCreate([
                    'stylist_id' => $stylist->id,
                    'day_of_week' => $days[$day],
                ], [
                    'start_time' => $settings->open_time,
                    'end_time' => $settings->close_time,
                    'is_available' => true,
                ]);
            }
        });
    }
}
