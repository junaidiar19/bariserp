<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

test('super admin can view the login screen', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('Baris ERP')
        ->assertSee('Sign in');
});

test('central dashboard requires authentication', function () {
    $this->get(route('central.dashboard'))
        ->assertRedirect(route('login'));
});

test('super admin can login to central dashboard', function () {
    Role::findOrCreate('Super Admin');

    $user = User::factory()->create([
        'email' => 'admin@bariserp.test',
        'password' => 'secret-password',
    ]);

    $user->assignRole('Super Admin');

    $this->post(route('login.store'), [
        'email' => 'admin@bariserp.test',
        'password' => 'secret-password',
    ])->assertRedirect(route('central.dashboard'));

    $this->assertAuthenticatedAs($user);
});

test('non super admin cannot login to central dashboard', function () {
    User::factory()->create([
        'email' => 'user@bariserp.test',
        'password' => 'secret-password',
    ]);

    $this->post(route('login.store'), [
        'email' => 'user@bariserp.test',
        'password' => 'secret-password',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('super admin can update profile', function () {
    Role::findOrCreate('Super Admin');

    $user = User::factory()->create();
    $user->assignRole('Super Admin');

    $this->actingAs($user)
        ->put(route('central.profile.update'), [
            'name' => 'Updated Admin',
            'email' => 'updated@bariserp.test',
        ])
        ->assertRedirect();

    expect($user->refresh())
        ->name->toBe('Updated Admin')
        ->email->toBe('updated@bariserp.test');
});

test('super admin can view profile page', function () {
    Role::findOrCreate('Super Admin');

    $user = User::factory()->create();
    $user->assignRole('Super Admin');

    $this->actingAs($user)
        ->get(route('central.profile.edit'))
        ->assertOk()
        ->assertSee('Profile information')
        ->assertSee('Update password');
});

test('super admin can update password', function () {
    Role::findOrCreate('Super Admin');

    $user = User::factory()->create([
        'password' => 'old-password',
    ]);
    $user->assignRole('Super Admin');

    $this->actingAs($user)
        ->put(route('central.profile.password.update'), [
            'current_password' => 'old-password',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])
        ->assertRedirect();

    expect(Hash::check('new-password', $user->refresh()->password))->toBeTrue();
});
