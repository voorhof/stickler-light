<?php

use App\Models\User;
use Illuminate\Support\Facades\Route;

it('redirects the legacy path to the home page', function (string $legacyPath) {
    $this->get($legacyPath)
        ->assertRedirect('/');
})->with([
    'home' => ['/home'],
    'welcome' => ['/welcome'],
]);

it('registers public authentication routes and redirects account paths by default', function () {
    expect((bool) config('stickler.options.enable_public_login'))->toBeTrue();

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
    ] as $routeName) {
        expect(Route::has($routeName))->toBeTrue();
    }

    expect(Route::has('filament.admin.auth.login'))->toBeTrue();

    $this->get('/admin/login')->assertOk();
    $this->get('/account')->assertRedirect('/account/dashboard');
    $this->get('/dashboard')->assertRedirect('/account/dashboard');
});

it('renders account navigation and authenticated customer logout controls when public login is enabled', function (bool $authenticated) {
    $user = User::factory()->create();

    if ($authenticated) {
        $this->actingAs($user);
    }

    $homeResponse = $this->get('/');

    $homeResponse->assertSee(route('account.dashboard'), false);

    if ($authenticated) {
        $homeResponse->assertSee(__('Log out'))
            ->assertSee(route('logout'), false);
    } else {
        $homeResponse->assertDontSee(route('logout'), false);
    }
})->with([
    'guest' => false,
    'authenticated customer' => true,
]);
