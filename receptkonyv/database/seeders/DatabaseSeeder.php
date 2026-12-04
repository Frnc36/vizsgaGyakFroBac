<?php

namespace Database\Seeders;

use App\Models\Kategoriak;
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
        User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        /* Kategoriak::factory()->createMany([
            ['nev' => 'főétel'],
            ['nev' => 'leves'],
            ['nev' => 'édesség'],
            ['nev' => 'saláta'],
        ]); */

        Kategoriak::factory()->create([
            'nev' => 'főétel'
        ]);
        Kategoriak::factory()->create([
            'nev' => 'leves'
        ]);
        Kategoriak::factory()->create([
            'nev' => 'édesség'
        ]);
        Kategoriak::factory()->create([
            'nev' => 'saláta'
        ]);
    }
}
