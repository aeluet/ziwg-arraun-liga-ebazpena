<?php

/*
| 5. ariketa — Arraunlarien CRUD-a eta balidazioa (2,5 puntu)
*/

use App\Enums\Aldea;
use App\Models\Arraunlaria;

require_once __DIR__.'/laguntzaileak.php';

test('the list shows every rower without pagination', function () {
    $kluba = klubaSortu('Hondarribia');
    $kategoria = kategoriaSortu('Jubenila');
    arraunlariaSortu(['izena' => 'Maite', 'abizenak' => 'Zubizarreta', 'kluba_id' => $kluba->id, 'kategoria_id' => $kategoria->id, 'aldea' => 'patroia']);
    arraunlariaSortu(['izena' => 'Unai', 'kluba_id' => null]);
    foreach (range(1, 18) as $i) {
        arraunlariaSortu();
    }

    $this->actingAs(userSortu())
        ->get(route('arraunlariak.index'))
        ->assertOk()
        ->assertViewHas('arraunlariak', fn ($arraunlariak) => count($arraunlariak) === 20)
        ->assertSee('Maite Zubizarreta')
        ->assertSee('Hondarribia')
        ->assertSee('Jubenila')
        ->assertSee('Patroia')
        ->assertSee('Librea');
});

test('the detail page shows the rower data', function () {
    $arraunlaria = arraunlariaSortu([
        'lizentzia' => 'BI-0003',
        'jaiotze_data' => '2008-02-17',
        'kluba_id' => klubaSortu('Urdaibai', 'Bermeo')->id,
    ]);

    $this->actingAs(userSortu())
        ->get(route('arraunlariak.show', $arraunlaria))
        ->assertOk()
        ->assertSee('BI-0003')
        ->assertSee('2008/02/17')
        ->assertSee('Urdaibai')
        ->assertSee('Bermeo');
});

test('the detail page returns 404 for a missing rower', function () {
    $this->actingAs(userSortu())
        ->get(route('arraunlariak.show', 999))
        ->assertNotFound();
});

test('admin sees the create and edit forms with categories and clubs', function () {
    $admin = adminSortu();
    kategoriaSortu('Beteranoa');
    klubaSortu('Kaiku');
    $arraunlaria = arraunlariaSortu(['izena' => 'Nerea']);

    $this->actingAs($admin)->get(route('arraunlariak.create'))
        ->assertOk()
        ->assertSee('Beteranoa')
        ->assertSee('Kaiku');

    $this->actingAs($admin)->get(route('arraunlariak.edit', $arraunlaria))
        ->assertOk()
        ->assertSee('Nerea')
        ->assertSee('Beteranoa')
        ->assertSee('Kaiku');
});

test('admin creates a rower', function () {
    $this->actingAs(adminSortu())
        ->post(route('arraunlariak.store'), arraunlariDatuak())
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('arraunlariak.index'))
        ->assertSessionHas('success');

    $arraunlaria = Arraunlaria::sole();

    expect($arraunlaria->izena)->toBe('Ane')
        ->and($arraunlaria->lizentzia)->toBe('GI-1234')
        ->and($arraunlaria->aldea)->toBe(Aldea::Istriborra)
        ->and($arraunlaria->aktibo)->toBeTrue();
});

test('admin creates a free inactive rower', function () {
    $this->actingAs(adminSortu())
        ->post(route('arraunlariak.store'), arraunlariDatuak(['kluba_id' => '', 'aktibo' => '0']))
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('arraunlariak.index'));

    expect(Arraunlaria::sole())
        ->kluba_id->toBeNull()
        ->aktibo->toBeFalse();
});

test('store rejects invalid data', function (array $datuak, string $eremua) {
    $this->actingAs(adminSortu())
        ->post(route('arraunlariak.store'), arraunlariDatuak($datuak))
        ->assertSessionHasErrors($eremua);

    expect(Arraunlaria::count())->toBe(0);
})->with([
    'missing name' => [['izena' => ''], 'izena'],
    'missing surnames' => [['abizenak' => ''], 'abizenak'],
    'name too long' => [['izena' => str_repeat('a', 256)], 'izena'],
    'missing license' => [['lizentzia' => ''], 'lizentzia'],
    'license too long' => [['lizentzia' => 'GI-12345678'], 'lizentzia'],
    'missing birth date' => [['jaiotze_data' => ''], 'jaiotze_data'],
    'birth date is not a date' => [['jaiotze_data' => 'atzo'], 'jaiotze_data'],
    'birth date today' => [['jaiotze_data' => now()->toDateString()], 'jaiotze_data'],
    'birth date in the future' => [['jaiotze_data' => now()->addYear()->toDateString()], 'jaiotze_data'],
    'weight too low' => [['pisua' => 39.99], 'pisua'],
    'weight too high' => [['pisua' => 150.01], 'pisua'],
    'weight not numeric' => [['pisua' => 'asko'], 'pisua'],
    'missing side' => [['aldea' => ''], 'aldea'],
    'unknown side' => [['aldea' => 'proa'], 'aldea'],
    'missing aktibo' => [['aktibo' => ''], 'aktibo'],
    'aktibo not boolean' => [['aktibo' => 'bai'], 'aktibo'],
    'missing category' => [['kategoria_id' => ''], 'kategoria_id'],
    'unknown category' => [['kategoria_id' => 999], 'kategoria_id'],
    'unknown club' => [['kluba_id' => 999], 'kluba_id'],
]);

test('the weight limits are accepted', function (float $pisua) {
    $this->actingAs(adminSortu())
        ->post(route('arraunlariak.store'), arraunlariDatuak(['pisua' => $pisua]))
        ->assertSessionHasNoErrors();
})->with([40, 150]);

test('store rejects a duplicated license', function () {
    arraunlariaSortu(['lizentzia' => 'GI-1234']);

    $this->actingAs(adminSortu())
        ->post(route('arraunlariak.store'), arraunlariDatuak())
        ->assertSessionHasErrors('lizentzia');
});

test('admin updates a rower keeping its own license', function () {
    $arraunlaria = arraunlariaSortu(['lizentzia' => 'GI-1234']);

    $this->actingAs(adminSortu())
        ->put(route('arraunlariak.update', $arraunlaria), arraunlariDatuak(['izena' => 'Izen berria', 'aldea' => 'patroia']))
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('arraunlariak.index'))
        ->assertSessionHas('success');

    expect($arraunlaria->fresh())
        ->izena->toBe('Izen berria')
        ->aldea->toBe(Aldea::Patroia);
});

test('update rejects the license of another rower', function () {
    arraunlariaSortu(['lizentzia' => 'GI-1234']);
    $arraunlaria = arraunlariaSortu(['lizentzia' => 'GI-9999']);

    $this->actingAs(adminSortu())
        ->put(route('arraunlariak.update', $arraunlaria), arraunlariDatuak())
        ->assertSessionHasErrors('lizentzia');
});

test('update also validates the data', function () {
    $arraunlaria = arraunlariaSortu();

    $this->actingAs(adminSortu())
        ->put(route('arraunlariak.update', $arraunlaria), arraunlariDatuak(['pisua' => 20, 'aldea' => 'proa']))
        ->assertSessionHasErrors(['pisua', 'aldea']);
});

test('admin deletes a rower', function () {
    $arraunlaria = arraunlariaSortu();

    $this->actingAs(adminSortu())
        ->delete(route('arraunlariak.destroy', $arraunlaria))
        ->assertRedirect(route('arraunlariak.index'))
        ->assertSessionHas('success');

    expect(Arraunlaria::find($arraunlaria->id))->toBeNull();
});
