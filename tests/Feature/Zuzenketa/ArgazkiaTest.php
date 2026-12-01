<?php

/*
| 6. ariketa — Argazkiaren igoera (1,5 puntu)
*/

use App\Models\Arraunlaria;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

require_once __DIR__.'/laguntzaileak.php';

beforeEach(function () {
    Storage::fake('public');
});

test('admin creates a rower with a photo stored in the public disk', function () {
    $this->actingAs(adminSortu())
        ->post(route('arraunlariak.store'), arraunlariDatuak([
            'argazkia' => UploadedFile::fake()->image('argazkia.jpg'),
        ]))
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('arraunlariak.index'));

    $arraunlaria = Arraunlaria::sole();

    expect($arraunlaria->argazkia)->toStartWith('arraunlariak/');

    Storage::disk('public')->assertExists($arraunlaria->argazkia);
});

test('the photo is optional', function () {
    $this->actingAs(adminSortu())
        ->post(route('arraunlariak.store'), arraunlariDatuak())
        ->assertSessionHasNoErrors();

    expect(Arraunlaria::sole()->argazkia)->toBeNull();
});

test('the photo is validated', function (UploadedFile $fitxategia) {
    $this->actingAs(adminSortu())
        ->post(route('arraunlariak.store'), arraunlariDatuak(['argazkia' => $fitxategia]))
        ->assertSessionHasErrors('argazkia');

    expect(Arraunlaria::count())->toBe(0);
})->with([
    'not an image' => fn () => UploadedFile::fake()->create('dokumentua.pdf', 10, 'application/pdf'),
    'gif not allowed' => fn () => UploadedFile::fake()->image('animazioa.gif'),
    'image too big' => fn () => UploadedFile::fake()->image('handia.jpg')->size(2049),
]);

test('webp and png photos are accepted', function (string $izena) {
    $this->actingAs(adminSortu())
        ->post(route('arraunlariak.store'), arraunlariDatuak(['argazkia' => UploadedFile::fake()->image($izena)]))
        ->assertSessionHasNoErrors();
})->with(['argazkia.webp', 'argazkia.png']);

test('updating without a new photo keeps the old one', function () {
    $arraunlaria = arraunlariaSortu(['lizentzia' => 'GI-1234', 'argazkia' => 'arraunlariak/zaharra.jpg']);
    Storage::disk('public')->put('arraunlariak/zaharra.jpg', 'x');

    $this->actingAs(adminSortu())
        ->put(route('arraunlariak.update', $arraunlaria), arraunlariDatuak())
        ->assertSessionHasNoErrors();

    expect($arraunlaria->fresh()->argazkia)->toBe('arraunlariak/zaharra.jpg');
    Storage::disk('public')->assertExists('arraunlariak/zaharra.jpg');
});

test('updating the photo replaces it and deletes the old file', function () {
    $arraunlaria = arraunlariaSortu(['lizentzia' => 'GI-1234', 'argazkia' => 'arraunlariak/zaharra.jpg']);
    Storage::disk('public')->put('arraunlariak/zaharra.jpg', 'x');

    $this->actingAs(adminSortu())
        ->put(route('arraunlariak.update', $arraunlaria), arraunlariDatuak([
            'argazkia' => UploadedFile::fake()->image('berria.png'),
        ]))
        ->assertSessionHasNoErrors();

    $arraunlaria->refresh();

    expect($arraunlaria->argazkia)->not->toBe('arraunlariak/zaharra.jpg');
    Storage::disk('public')->assertMissing('arraunlariak/zaharra.jpg');
    Storage::disk('public')->assertExists($arraunlaria->argazkia);
});

test('deleting a rower deletes its photo', function () {
    $arraunlaria = arraunlariaSortu(['argazkia' => 'arraunlariak/argazkia.jpg']);
    Storage::disk('public')->put('arraunlariak/argazkia.jpg', 'x');

    $this->actingAs(adminSortu())
        ->delete(route('arraunlariak.destroy', $arraunlaria))
        ->assertRedirect(route('arraunlariak.index'));

    Storage::disk('public')->assertMissing('arraunlariak/argazkia.jpg');
});
