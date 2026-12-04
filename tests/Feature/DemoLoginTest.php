<?php

use App\Models\Appointment;
use App\Models\SalonSetting;
use App\Models\Service;
use App\Models\StylistAvailability;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\ServicesSeeder;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;

beforeEach(function () {
    config(['demo.login_enabled' => true]);
    Mail::fake();
    Notification::fake();
    Event::fake([Registered::class]);
});

test('disabled demo entry hides the button and rejects account creation', function () {
    config(['demo.login_enabled' => false]);

    $this->get('/')->assertOk()->assertDontSee('Try as Customer');
    $this->post(route('demo.login'))->assertNotFound();
    $this->assertGuest();
    $this->assertDatabaseCount('users', 0);
});

test('the guest homepage offers a CSRF form and demo entry is POST only', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('REGISTER NOW')
        ->assertSee('Try as Customer')
        ->assertSee('action="' . route('demo.login') . '"', false)
        ->assertSee('method="POST"', false)
        ->assertSee('name="_token"', false);

    $this->get(route('demo.login'))->assertStatus(405);
    $this->assertDatabaseCount('users', 0);
});

test('demo entry creates a random customer and regenerates the session without email', function () {
    $this->withSession(['visitor_marker' => 'preserved']);
    $sessionId = session()->getId();

    $this->post(route('demo.login'), ['role' => 'admin', 'email' => 'ignored@example.com'])
        ->assertRedirect(route('customer.book.create'))
        ->assertSessionHas('visitor_marker', 'preserved');

    $this->assertAuthenticated();
    $this->assertDatabaseCount('users', 1);
    $customer = Auth::user();

    expect($customer->role)->toBe('customer')
        ->and($customer->name)->toBe('Demo Customer')
        ->and($customer->email)->toMatch('/^demo-[0-9a-f-]{36}@example\.com$/')
        ->and(Hash::info($customer->password)['algoName'])->toBe('bcrypt')
        ->and(session()->getId())->not->toBe($sessionId);

    Mail::assertNothingSent();
    Mail::assertNothingQueued();
    Notification::assertNothingSent();
    Event::assertNotDispatched(Registered::class);
});

test('signed-in visitors keep their current account', function (string $role) {
    $user = User::factory()->create(['role' => $role]);
    $this->actingAs($user);

    $this->get('/')->assertOk()->assertDontSee('Try as Customer');
    $this->post(route('demo.login'))->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($user);
    $this->assertDatabaseCount('users', 1);
})->with(['customer', 'admin', 'stylist']);

test('demo entry requires a valid CSRF token', function () {
    // Exercise CSRF instead of Laravel's usual test-environment bypass.
    $this->app->instance('env', 'local');
    $this->withSession(['_token' => 'valid-demo-csrf-token']);

    $this->post(route('demo.login'))->assertStatus(419);
    $this->post(route('demo.login'), ['_token' => 'invalid-token'])->assertStatus(419);
    $this->assertGuest();
    $this->assertDatabaseCount('users', 0);

    $this->post(route('demo.login'), ['_token' => 'valid-demo-csrf-token'])
        ->assertRedirect(route('customer.book.create'));
    $this->assertDatabaseCount('users', 1);
});

test('guest demo account creation is rate limited', function () {
    for ($attempt = 0; $attempt < 5; $attempt++) {
        $this->post(route('demo.login'))->assertRedirect(route('customer.book.create'));
        $this->post(route('logout'))->assertRedirect('/');
    }

    $this->post(route('demo.login'))->assertStatus(429);
    $this->assertGuest();
    $this->assertDatabaseCount('users', 5);
});

test('demo visitors can book and cannot access another visitors booking or privileged dashboards', function () {
    $this->travelTo(Carbon::parse('2030-01-06 08:00:00'));
    $this->seed(ServicesSeeder::class);
    $stylist = User::factory()->create(['role' => 'stylist']);
    $seededCustomer = User::factory()->create(['role' => 'customer', 'email' => 'customer@example.com']);
    SalonSetting::create([
        'open_days' => ['mon'], 'open_time' => '09:00', 'close_time' => '18:00',
        'slot_interval_minutes' => 30, 'cancel_cutoff_minutes' => 60,
    ]);
    StylistAvailability::create([
        'stylist_id' => $stylist->id, 'day_of_week' => 1,
        'start_time' => '09:00', 'end_time' => '18:00', 'is_available' => true,
    ]);

    $this->post(route('demo.login'))->assertRedirect(route('customer.book.create'));
    $firstVisitor = Auth::user();
    expect($firstVisitor->id)->not->toBe($seededCustomer->id);

    $this->get(route('customer.book.create'))->assertOk()->assertSee('Basic Haircut');
    $service = Service::where('name', 'Basic Haircut')->sole();
    $date = now()->addDay()->toDateString();
    $slots = $this->getJson(route('customer.available-slots', [
        'service_id' => $service->id, 'date' => $date,
    ]))->assertOk()->json('slots');
    expect($slots)->not->toBeEmpty();
    $time = $slots[0];

    $this->post(route('customer.book.store'), [
        'service_id' => $service->id, 'date' => $date, 'time' => $time,
    ])->assertSessionHasNoErrors()->assertRedirect(route('customer.appointments.index'));

    $this->get(route('customer.appointments.index'))->assertOk();
    $this->get(route('customer.appointments.index'))
        ->assertOk()->assertSee('Basic Haircut')->assertSee('Pending');
    $this->get(route('customer.book.create'))->assertOk();
    $this->get(route('customer.book.create'))->assertOk();
    $this->assertDatabaseCount('users', 3);
    $this->assertDatabaseCount('appointments', 1);

    $appointment = Appointment::sole();
    expect($appointment->customer_id)->toBe($firstVisitor->id)
        ->and($appointment->service_id)->toBe($service->id)
        ->and($appointment->start_at->format('Y-m-d H:i'))->toBe("{$date} {$time}")
        ->and($appointment->status)->toBe('pending');
    $this->get(route('admin.dashboard'))->assertForbidden();
    $this->get(route('stylist.dashboard'))->assertForbidden();

    $this->post(route('logout'))->assertRedirect('/');
    $this->post(route('demo.login'))->assertRedirect(route('customer.book.create'));
    $secondVisitor = Auth::user();
    expect($secondVisitor->id)->not->toBe($firstVisitor->id)
        ->and($secondVisitor->email)->not->toBe($firstVisitor->email);

    $this->get(route('customer.appointments.index'))
        ->assertOk()->assertSee('No appointments yet.')->assertDontSee('Basic Haircut');
    $this->post(route('customer.appointments.cancel', $appointment))->assertForbidden();
    $this->get(route('admin.dashboard'))->assertForbidden();
    $this->get(route('stylist.dashboard'))->assertForbidden();
    expect($appointment->fresh()->status)->toBe('pending');
    $this->assertDatabaseCount('users', 4);
    $this->assertDatabaseCount('appointments', 1);
});
