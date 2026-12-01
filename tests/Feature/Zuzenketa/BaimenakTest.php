<?php

/*
| 7. ariketa — Baimenak (1 puntu)
*/

use App\Models\Arraunlaria;

require_once __DIR__.'/laguntzaileak.php';

test('guests are redirected to login', function () {
    $arraunlaria = arraunlariaSortu();

    $this->get(route('arraunlariak.index'))->assertRedirect(route('login'));
    $this->get(route('arraunlariak.show', $arraunlaria))->assertRedirect(route('login'));
    $this->post(route('arraunlariak.store'), [])->assertRedirect(route('login'));
    $this->delete(route('arraunlariak.destroy', $arraunlaria))->assertRedirect(route('login'));

    expect(Arraunlaria::count())->toBe(1);
});

test('regular users can list and see rowers', function () {
    $arraunlaria = arraunlariaSortu();
    $user = userSortu();

    $this->actingAs($user)->get(route('arraunlariak.index'))->assertOk();
    $this->actingAs($user)->get(route('arraunlariak.show', $arraunlaria))->assertOk();
});

test('regular users are forbidden from storing and updating rowers', function () {
    $user = userSortu();
    $arraunlaria = arraunlariaSortu(['izena' => 'Jatorrizkoa']);

    $this->actingAs($user)->post(route('arraunlariak.store'), arraunlariDatuak())->assertForbidden();
    $this->actingAs($user)->put(route('arraunlariak.update', $arraunlaria), arraunlariDatuak())->assertForbidden();

    expect(Arraunlaria::count())->toBe(1)
        ->and($arraunlaria->fresh()->izena)->toBe('Jatorrizkoa');
});

test('regular users are forbidden from deleting rowers', function () {
    $arraunlaria = arraunlariaSortu();

    $this->actingAs(userSortu())
        ->delete(route('arraunlariak.destroy', $arraunlaria))
        ->assertForbidden();

    expect(Arraunlaria::find($arraunlaria->id))->not->toBeNull();
});
