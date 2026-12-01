<?php

/*
| 1. ariketa — Migrazioak (2 puntu)
*/

use App\Models\Arraunlaria;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

require_once __DIR__.'/laguntzaileak.php';

test('the tables have the required columns', function () {
    expect(Schema::hasColumns('kategoriak', ['id', 'izena', 'created_at', 'updated_at']))->toBeTrue()
        ->and(Schema::hasColumns('klubak', ['id', 'izena', 'herria', 'created_at', 'updated_at']))->toBeTrue()
        ->and(Schema::hasColumns('arraunlariak', [
            'id', 'izena', 'abizenak', 'lizentzia', 'jaiotze_data', 'pisua', 'aldea',
            'aktibo', 'argazkia', 'kategoria_id', 'kluba_id', 'created_at', 'updated_at',
        ]))->toBeTrue()
        ->and(Schema::hasColumn('users', 'role'))->toBeTrue();
});

test('the role column defaults to user', function () {
    DB::table('users')->insert(['name' => 'Ane', 'email' => 'ane@example.com', 'password' => 'x']);

    expect(DB::table('users')->where('email', 'ane@example.com')->value('role'))->toBe('user');
});

test('the role migration can be rolled back', function () {
    $fitxategia = collect(glob(database_path('migrations/*.php')))
        ->first(fn (string $bidea) => preg_match("/Schema::table\(\s*'users'/", file_get_contents($bidea)) === 1);

    expect($fitxategia)->not->toBeNull();

    (require $fitxategia)->down();

    expect(Schema::hasColumn('users', 'role'))->toBeFalse();
});

test('nullable columns and defaults are defined', function () {
    $kategoriaId = DB::table('kategoriak')->insertGetId(['izena' => 'Seniorra']);
    DB::table('klubak')->insert(['izena' => 'Orio']);

    DB::table('arraunlariak')->insert([
        'izena' => 'Ane',
        'abizenak' => 'Etxeberria',
        'lizentzia' => 'GI-0001',
        'jaiotze_data' => '2001-04-12',
        'pisua' => 62.5,
        'aldea' => 'ababorra',
        'kategoria_id' => $kategoriaId,
    ]);

    $errenkada = DB::table('arraunlariak')->first();

    expect((bool) $errenkada->aktibo)->toBeTrue()
        ->and($errenkada->argazkia)->toBeNull()
        ->and($errenkada->kluba_id)->toBeNull()
        ->and(DB::table('klubak')->value('herria'))->toBeNull();
});

test('the license and the category name are unique', function () {
    arraunlariaSortu(['lizentzia' => 'GI-0001']);

    expect(fn () => arraunlariaSortu(['lizentzia' => 'GI-0001']))->toThrow(QueryException::class)
        ->and(fn () => DB::table('kategoriak')->insert([['izena' => 'Kadetea'], ['izena' => 'Kadetea']]))->toThrow(QueryException::class);
});

test('a category with rowers cannot be deleted', function () {
    $arraunlaria = arraunlariaSortu();

    expect(fn () => DB::table('kategoriak')->where('id', $arraunlaria->kategoria_id)->delete())
        ->toThrow(QueryException::class);
});

test('deleting a club leaves its rowers free', function () {
    $arraunlaria = arraunlariaSortu();

    DB::table('klubak')->where('id', $arraunlaria->kluba_id)->delete();

    expect(Arraunlaria::find($arraunlaria->id))->not->toBeNull()
        ->kluba_id->toBeNull();
});
