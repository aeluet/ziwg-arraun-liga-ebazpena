<?php

/*
| 4. ariketa — Ibilbideak (0,5 puntu)
*/

use Illuminate\Support\Facades\Route;

require_once __DIR__.'/laguntzaileak.php';

test('the resource routes exist with the right methods and uris', function (string $izena, string $metodoa, string $uri) {
    $ibilbidea = Route::getRoutes()->getByName($izena);

    expect($ibilbidea)->not->toBeNull()
        ->and($ibilbidea->methods())->toContain($metodoa)
        ->and($ibilbidea->uri())->toBe($uri)
        ->and($ibilbidea->gatherMiddleware())->toContain('auth');
})->with([
    'index' => ['arraunlariak.index', 'GET', 'arraunlariak'],
    'create' => ['arraunlariak.create', 'GET', 'arraunlariak/create'],
    'store' => ['arraunlariak.store', 'POST', 'arraunlariak'],
    'show' => ['arraunlariak.show', 'GET', 'arraunlariak/{arraunlaria}'],
    'edit' => ['arraunlariak.edit', 'GET', 'arraunlariak/{arraunlaria}/edit'],
    'update' => ['arraunlariak.update', 'PUT', 'arraunlariak/{arraunlaria}'],
    'destroy' => ['arraunlariak.destroy', 'DELETE', 'arraunlariak/{arraunlaria}'],
]);
