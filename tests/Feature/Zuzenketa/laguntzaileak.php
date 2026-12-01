<?php

/*
|--------------------------------------------------------------------------
| Zuzenketa-testen laguntzaileak
|--------------------------------------------------------------------------
|
| Ez dute factory berririk behar (Breeze-ren UserFactory bakarrik), beraz
| karpeta hau ikaslearen proiektuan kopiatu eta zuzenean exekuta daiteke.
|
*/

use App\Models\Arraunlaria;
use App\Models\Kategoria;
use App\Models\Kluba;
use App\Models\User;

if (! function_exists('adminSortu')) {
    function adminSortu(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    function userSortu(): User
    {
        return User::factory()->create(['role' => 'user']);
    }

    function kategoriaSortu(?string $izena = null): Kategoria
    {
        return Kategoria::create(['izena' => $izena ?? fake()->unique()->word()]);
    }

    function klubaSortu(?string $izena = null, ?string $herria = null): Kluba
    {
        return Kluba::create(['izena' => $izena ?? fake()->unique()->city(), 'herria' => $herria]);
    }

    /**
     * @param  array<string, mixed>  $gainidatzi
     */
    function arraunlariaSortu(array $gainidatzi = []): Arraunlaria
    {
        return Arraunlaria::create(array_merge([
            'izena' => fake()->firstName(),
            'abizenak' => fake()->lastName(),
            'lizentzia' => fake()->unique()->bothify('GI-####'),
            'jaiotze_data' => '2000-05-20',
            'pisua' => 70.5,
            'aldea' => 'ababorra',
            'aktibo' => true,
            'argazkia' => null,
            'kategoria_id' => kategoriaSortu()->id,
            'kluba_id' => klubaSortu()->id,
        ], $gainidatzi));
    }

    /**
     * Formularioak bidaltzen dituen datu zuzenak.
     *
     * @param  array<string, mixed>  $gainidatzi
     * @return array<string, mixed>
     */
    function arraunlariDatuak(array $gainidatzi = []): array
    {
        return array_merge([
            'izena' => 'Ane',
            'abizenak' => 'Etxeberria Lasa',
            'lizentzia' => 'GI-1234',
            'jaiotze_data' => '2001-04-12',
            'pisua' => '62.50',
            'aldea' => 'istriborra',
            'aktibo' => '1',
            'kategoria_id' => kategoriaSortu()->id,
            'kluba_id' => klubaSortu()->id,
        ], $gainidatzi);
    }
}
