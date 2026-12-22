<?php

namespace Database\Seeders;

use App\Models\User;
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
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        foreach ([['P1 Critique', 60, 480], ['P2 Majeure', 240, 960], ['P3 Mineure', 480, 2400]] as [$name, $response, $resolution]) {
    \App\Models\SlaLevel::updateOrCreate(
        ['name' => $name],
        ['response_minutes' => $response, 'resolution_minutes' => $resolution]
    );
}
    }
}
