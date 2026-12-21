<?php

use App\Models\User;

it('keeps the admin flag and preferred locale on mass assignment', function () {
    // The dashboard user form mass-assigns these, so they must stay fillable
    // and cast, as they are on Cachet\Models\User.
    $user = User::forceCreate([
        'name' => 'Mass Assignment',
        'email' => 'mass@example.com',
        'password' => 'password',
    ])->fill([
        'is_admin' => true,
        'preferred_locale' => 'de',
    ]);
    $user->save();

    expect($user->fresh())
        ->is_admin->toBeTrue()
        ->preferred_locale->toBe('de');
});
