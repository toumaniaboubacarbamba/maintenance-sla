<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Holiday;
use App\Models\SlaLevel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        foreach (Client::DEFAULT_SERVICES as $serviceName) {
            Client::firstOrCreate(['name' => $serviceName]);
        }

        foreach ([['P1 Critique', 60, 480], ['P2 Majeure', 240, 960], ['P3 Mineure', 480, 2400]] as [$name, $response, $resolution]) {
            SlaLevel::updateOrCreate(
                ['name' => $name],
                ['response_minutes' => $response, 'resolution_minutes' => $resolution]
            );
        }

        foreach ([
            '2026-12-25' => 'Noël',
            '2027-01-01' => 'Jour de l’An',
            '2027-03-29' => 'Lundi de Pâques',
            '2027-05-01' => 'Fête du Travail',
            '2027-05-06' => 'Ascension',
            '2027-05-17' => 'Lundi de Pentecôte',
            '2027-08-07' => 'Fête nationale',
            '2027-08-15' => 'Assomption',
            '2027-11-01' => 'Toussaint',
            '2027-11-15' => 'Journée de la Paix',
            '2027-12-25' => 'Noël',
        ] as $date => $name) {
            if (! Holiday::whereDate('date', $date)->exists()) {
                Holiday::create(compact('date', 'name'));
            }
        }
    }
}
