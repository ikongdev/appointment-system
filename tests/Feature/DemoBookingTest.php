<?php

use App\Models\Appointment;
use App\Models\Service;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\DemoSeeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

beforeEach(function () {
    $this->originalSeedEnvironment = [];

    foreach (['SEED_ADMIN_PASSWORD', 'SEED_STYLIST_PASSWORD', 'SEED_CUSTOMER_PASSWORD'] as $key) {
        $this->originalSeedEnvironment[$key] = [getenv($key), $_ENV[$key] ?? null, $_SERVER[$key] ?? null];
        $password = Str::random(32);

        putenv("{$key}={$password}");
        $_ENV[$key] = $password;
        $_SERVER[$key] = $password;
    }
});

afterEach(function () {
    foreach ($this->originalSeedEnvironment as $key => [$process, $environment, $server]) {
        putenv($process === false ? $key : "{$key}={$process}");

        if ($environment === null) {
            unset($_ENV[$key]);
        } else {
            $_ENV[$key] = $environment;
        }

        if ($server === null) {
            unset($_SERVER[$key]);
        } else {
            $_SERVER[$key] = $server;
        }
    }
});

test('a demo customer can book an available haircut and see it in My Appointments', function () {
    $this->travelTo(Carbon::parse('2030-01-06 08:00:00'));
    $this->seed(DemoSeeder::class);

    $customer = User::where('email', 'customer@example.com')->firstOrFail();
    $this->actingAs($customer);

    $this->get(route('customer.book.create'))
        ->assertOk()
        ->assertSee('Basic Haircut');

    $service = Service::where('name', 'Basic Haircut')->firstOrFail();
    $date = now()->addDay()->toDateString(); // Monday, after the frozen Sunday.

    $availability = $this->getJson(route('customer.available-slots', [
        'service_id' => $service->id,
        'date' => $date,
    ]))->assertOk()->assertJsonStructure(['slots']);

    $slots = $availability->json('slots');
    expect($slots)->not->toBeEmpty();
    $time = $slots[0];
    $start = Carbon::parse("{$date} {$time}");

    $this->post(route('customer.book.store'), [
        'service_id' => $service->id,
        'date' => $date,
        'time' => $time,
    ])->assertSessionHasNoErrors()
        ->assertRedirect(route('customer.appointments.index'));

    // Make a fresh request so the status assertion cannot rely on the success flash alone.
    $this->get(route('customer.appointments.index'))->assertOk();
    $this->get(route('customer.appointments.index'))
        ->assertOk()
        ->assertSee('MY APPOINTMENTS')
        ->assertSee('Basic Haircut')
        ->assertSee('Pending');

    $this->assertDatabaseCount('appointments', 1);
    $appointment = Appointment::sole();

    expect($appointment->customer_id)->toBe($customer->id)
        ->and($appointment->service_id)->toBe($service->id)
        ->and($appointment->status)->toBe('pending')
        ->and($appointment->start_at->equalTo($start))->toBeTrue()
        ->and($appointment->end_at->equalTo($start->copy()->addMinutes($service->duration_minutes)))->toBeTrue();
});

test('demo seeding is repeatable and preserves existing appointments', function () {
    $this->seed(DemoSeeder::class);

    $this->assertDatabaseCount('users', 3);
    $this->assertDatabaseCount('services', 17);
    $this->assertDatabaseCount('salon_settings', 1);
    $this->assertDatabaseCount('stylist_availabilities', 6);

    Appointment::create([
        'customer_id' => User::where('email', 'customer@example.com')->sole()->id,
        'stylist_id' => User::where('email', 'stylist@example.com')->sole()->id,
        'service_id' => Service::where('name', 'Basic Haircut')->sole()->id,
        'start_at' => '2030-01-07 11:00:00',
        'end_at' => '2030-01-07 11:30:00',
        'status' => 'approved',
        'notes' => 'Existing appointment',
    ]);

    $tables = ['users', 'services', 'salon_settings', 'stylist_availabilities', 'appointments'];
    $snapshot = [];

    foreach ($tables as $table) {
        $snapshot[$table] = DB::table($table)->orderBy('id')->get()
            ->map(fn ($row) => (array) $row)->all();
    }

    $this->seed(DemoSeeder::class);

    foreach ($tables as $table) {
        $this->assertDatabaseCount($table, count($snapshot[$table]));
        expect(DB::table($table)->orderBy('id')->get()->map(fn ($row) => (array) $row)->all())
            ->toEqual($snapshot[$table]);
    }
});
