<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Event;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        Event::create([
            'name' => 'Summer Festival',
            'date' => '2026-06-12'
        ]);

        Event::create([
            'name' => 'Tech Conference',
            'date' => '2026-07-03'
        ]);

        Event::create([
            'name' => 'Gaming Night',
            'date' => '2026-08-20'
        ]);
    }
}
