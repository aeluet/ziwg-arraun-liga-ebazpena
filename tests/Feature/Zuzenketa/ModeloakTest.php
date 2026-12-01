<?php

/*
| 2. ariketa — Enum-ak, modeloak eta erlazioak (2 puntu)
*/

use App\Enums\Aldea;
use App\Enums\Role;
use App\Models\Arraunlaria;
use App\Models\Kategoria;
use App\Models\Kluba;
use App\Models\User;
use Carbon\CarbonInterface;

require_once __DIR__.'/laguntzaileak.php';

test('the Role enum has the admin and user cases', function () {
    expect(Role::Admin->value)->toBe('admin')
        ->and(Role::User->value)->toBe('user')
        ->and(Role::cases())->toHaveCount(2);
});

test('the Aldea enum has the three sides', function () {
    expect(Aldea::Ababorra->value)->toBe('ababorra')
        ->and(Aldea::Istriborra->value)->toBe('istriborra')
        ->and(Aldea::Patroia->value)->toBe('patroia')
        ->and(Aldea::cases())->toHaveCount(3);
});

test('the models use the right tables', function () {
    expect((new Kategoria)->getTable())->toBe('kategoriak')
        ->and((new Kluba)->getTable())->toBe('klubak')
        ->and((new Arraunlaria)->getTable())->toBe('arraunlariak');
});

test('the role is fillable and cast to the Role enum', function () {
    $user = User::create(['name' => 'Ane', 'email' => 'ane@example.com', 'password' => 'password', 'role' => 'admin']);

    $this->assertDatabaseHas('users', ['id' => $user->id, 'role' => 'admin']);

    expect($user->fresh()->role)->toBe(Role::Admin);
});

test('new registered users get the user role', function () {
    $this->post('/register', [
        'name' => 'Jon',
        'email' => 'jon@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    expect(User::where('email', 'jon@example.com')->sole()->role)->toBe(Role::User);
});

test('the rower casts aldea to the enum, the birth date to a date and aktibo to boolean', function () {
    $arraunlaria = arraunlariaSortu(['aldea' => 'patroia', 'jaiotze_data' => '2001-04-12', 'aktibo' => 1])->fresh();

    expect($arraunlaria->aldea)->toBe(Aldea::Patroia)
        ->and($arraunlaria->jaiotze_data)->toBeInstanceOf(CarbonInterface::class)
        ->and($arraunlaria->jaiotze_data->format('Y/m/d'))->toBe('2001/04/12')
        ->and($arraunlaria->aktibo)->toBeTrue();
});

test('the relations work in both directions', function () {
    $kategoria = kategoriaSortu('Seniorra');
    $kluba = klubaSortu('Orio', 'Orio');
    $arraunlaria = arraunlariaSortu(['kategoria_id' => $kategoria->id, 'kluba_id' => $kluba->id]);
    arraunlariaSortu(['kategoria_id' => $kategoria->id, 'kluba_id' => $kluba->id]);

    expect($arraunlaria->kategoria)->toBeInstanceOf(Kategoria::class)
        ->and($arraunlaria->kategoria->izena)->toBe('Seniorra')
        ->and($arraunlaria->kluba)->toBeInstanceOf(Kluba::class)
        ->and($arraunlaria->kluba->herria)->toBe('Orio')
        ->and($kategoria->arraunlariak)->toHaveCount(2)
        ->and($kluba->arraunlariak)->toHaveCount(2);
});

test('a free rower has no club', function () {
    expect(arraunlariaSortu(['kluba_id' => null])->kluba)->toBeNull();
});
