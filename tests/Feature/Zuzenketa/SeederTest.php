<?php

/*
| 3. ariketa — Seeder-a (0,5 puntu)
*/

use App\Enums\Role;
use App\Models\Arraunlaria;
use App\Models\Kategoria;
use App\Models\Kluba;
use App\Models\User;

require_once __DIR__.'/laguntzaileak.php';

test('the seeder creates an admin and a regular user', function () {
    $this->seed();

    expect(User::where('role', Role::Admin)->count())->toBeGreaterThanOrEqual(1)
        ->and(User::where('role', Role::User)->count())->toBeGreaterThanOrEqual(1);
});

test('the seeder creates categories, clubs and rowers', function () {
    $this->seed();

    expect(Kategoria::count())->toBeGreaterThanOrEqual(4)
        ->and(Kluba::count())->toBeGreaterThanOrEqual(4)
        ->and(Arraunlaria::count())->toBeGreaterThanOrEqual(6)
        ->and(Arraunlaria::whereNull('kluba_id')->count())->toBeGreaterThanOrEqual(1);
});
