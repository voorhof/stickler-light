<?php

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\Feature\routes\BootsWithPublicLoginDisabled;

pest()->use(BootsWithPublicLoginDisabled::class)
    ->use(LazilyRefreshDatabase::class);

it('omits public authentication routes and account redirects when disabled', function () {
    expect(config('stickler.options.enable_public_login'))->toBeFalse();

    foreach ([
        'login',
        'register',
        'logout',
        'password.request',
        'password.email',
        'password.reset',
        'password.store',
        'password.confirm',
        'password.update',
        'verification.notice',
        'verification.verify',
        'verification.send',
        'account.dashboard',
        'account.profile',
        'account.profile.update',
        'account.profile.destroy',
        'account.orders.index',
        'account.orders.show',
    ] as $routeName) {
        expect(Route::has($routeName))->toBeFalse();
    }

    expect(Route::has('filament.admin.auth.login'))->toBeTrue();

    $this->get('/admin/login')->assertOk();
    $this->get('/account')->assertNotFound();
    $this->get('/dashboard')->assertNotFound();
});
