<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\SectionMaster\PageSectionsSeeder;
use Database\Seeders\SectionMaster\MicroPageSectionsSeeder;
use Database\Seeders\SectionMaster\NonInstituteSectionSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            PageSectionsSeeder::class,
            MicroPageSectionsSeeder::class,
            NonInstituteSectionSeeder::class,
        ]);

        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => 'password',
                'email_verified_at' => now(),
            ]
        );
    }
}