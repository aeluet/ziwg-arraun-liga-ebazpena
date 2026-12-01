<?php

namespace Database\Seeders;

use App\Enums\Aldea;
use App\Enums\Role;
use App\Models\Arraunlaria;
use App\Models\Kategoria;
use App\Models\Kluba;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@arraunliga.eus',
            'role' => Role::Admin,
            'password' => Hash::make('Admin-12345'),
        ]);

        User::factory()->create([
            'name' => 'Zalea',
            'email' => 'zalea@arraunliga.eus',
            'password' => Hash::make('Zalea-12345'),
        ]);

        $kategoriak = collect(['Kadetea', 'Jubenila', 'Seniorra', 'Beteranoa'])
            ->mapWithKeys(fn (string $izena) => [$izena => Kategoria::create(['izena' => $izena])]);

        $klubak = collect([
            ['izena' => 'Orio', 'herria' => 'Orio'],
            ['izena' => 'Hondarribia', 'herria' => 'Hondarribia'],
            ['izena' => 'Urdaibai', 'herria' => 'Bermeo'],
            ['izena' => 'Kaiku', 'herria' => 'Sestao'],
        ])->mapWithKeys(fn (array $kluba) => [$kluba['izena'] => Kluba::create($kluba)]);

        $arraunlariak = [
            ['Ane', 'Etxeberria Lasa', 'GI-0001', '2001-04-12', 62.5, Aldea::Ababorra, 'Seniorra', 'Orio'],
            ['Jon', 'Arrieta Goikoetxea', 'GI-0002', '1998-09-30', 81.2, Aldea::Istriborra, 'Seniorra', 'Hondarribia'],
            ['Maite', 'Zubizarreta Uria', 'BI-0003', '2008-02-17', 55.0, Aldea::Patroia, 'Jubenila', 'Urdaibai'],
            ['Iker', 'Larrañaga Mendia', 'BI-0004', '2010-06-05', 58.4, Aldea::Ababorra, 'Kadetea', 'Kaiku'],
            ['Nerea', 'Olano Ibarra', 'GI-0005', '1979-11-23', 66.8, Aldea::Istriborra, 'Beteranoa', 'Orio'],
            ['Unai', 'Garmendia Txapartegi', 'GI-0006', '2002-01-08', 78.9, Aldea::Ababorra, 'Seniorra', null],
        ];

        foreach ($arraunlariak as [$izena, $abizenak, $lizentzia, $jaiotzeData, $pisua, $aldea, $kategoria, $kluba]) {
            Arraunlaria::create([
                'izena' => $izena,
                'abizenak' => $abizenak,
                'lizentzia' => $lizentzia,
                'jaiotze_data' => $jaiotzeData,
                'pisua' => $pisua,
                'aldea' => $aldea,
                'aktibo' => $izena !== 'Nerea',
                'kategoria_id' => $kategoriak[$kategoria]->id,
                'kluba_id' => $kluba ? $klubak[$kluba]->id : null,
            ]);
        }
    }
}
