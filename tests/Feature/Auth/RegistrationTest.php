<?php

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertStatus(200);
});

test('new users can register', function (string $role) {
    $response = $this->post('/register', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'role' => $role,
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));

    $this->assertDatabaseHas('users', [
        'email' => 'test@example.com',
        'role' => $role,
    ]);
})->with([
    'customer' => ['customer'],
    'stylist' => ['stylist'],
]);

test('users cannot register with a missing or unsupported role', function (?string $role) {
    $attributes = [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ];

    if ($role !== null) {
        $attributes['role'] = $role;
    }

    $response = $this->from('/register')->post('/register', $attributes);

    $response->assertSessionHasErrors('role');
    $this->assertGuest();
    $this->assertDatabaseMissing('users', ['email' => $attributes['email']]);
})->with([
    'omitted role' => [null],
    'admin role' => ['admin'],
]);
