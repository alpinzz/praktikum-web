<?php

namespace Database\Seeders;

use App\Models\Division;
use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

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

        $adminRole = Role::create(['name' => 'admin']);
        $authorRole = Role::create(['name' => 'author']);

        $divisions = [
            'BPH',
            'Organisasi',
            'Kader',
            'Hikmah',
            'Tabligh',
            'RPK',
            'Olahraga dan Kepemudaan',
            'Medkom'
        ];

        foreach($divisions as $division) {
            Division::create([
                'name' => $division,
                'slug' => Str::slug($division)
            ]);
        }

        // User::create([
        //     'name' => 'medkom',
        //     'username' => 'medkom',
        //     'email' => 'medkom@gmail.com',
        //     'password' => Hash::make('medkom123'),
        //     'role_id' => $authorRole->id,
        //     'division_id' => 8,
        // ]);
        // User::create([
        //     'name' => 'admin',
        //     'email' => 'admin@gmail.com',
        //     'password' => Hash::make('admin123'),
        //     'role_id' => 1,
        //     'division_id' => null,
        //     'email_verified_at' => now()
        // ]);

        echo "Database seeded successfully";
    }
}
