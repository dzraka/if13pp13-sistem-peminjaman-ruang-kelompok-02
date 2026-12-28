<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'admin',
            'email' => 'admin@uisi.ac.id',
            'password' => 'password',
            'role' => 'admin',
            'nim' => null,
            'nip' => fake()->regexify('[0-9]{18}'),
            'department' => null,
        ]);

        User::factory()->create([
            'name' => 'mahasiswa',
            'email' => 'mahasiswa@student.uisi.ac.id',
            'password' => 'password',
            'role' => 'mahasiswa',
            'nim' => fake()->regexify('[0-9]{10}'),
            'nip' => null,
            'department' => 'informatika',
        ]);

        User::factory()->create([
            'name' => 'Mochamad Dzaki Raka Maulana',
            'email' => 'mochamad.maulana232@student.uisi.ac.id',
            'password' => 'password',
            'role' => 'mahasiswa',
            'nim' => '3012310016',
            'nip' => null,
            'department' => 'informatika',
        ]);

        User::factory()->create([
            'name' => 'Rio Octavian Mangembulude',
            'email' => 'rio.mangembulude23@student.uisi.ac.id',
            'password' => 'password',
            'role' => 'mahasiswa',
            'nim' => '3012310037',
            'nip' => null,
            'department' => 'informatika',
        ]);

        User::factory()->create([
            'name' => 'Nabila Rana Pradipta',
            'email' => 'nabila.pradipta23@student.uisi.ac.id',
            'password' => 'password',
            'role' => 'mahasiswa',
            'nim' => '3012310028',
            'nip' => null,
            'department' => 'informatika',
        ]);

        User::factory()->create([
            'name' => 'Nasywa Zahrainda Syafana',
            'email' => 'nasywa.syafana23@student.uisi.ac.id',
            'password' => 'password',
            'role' => 'mahasiswa',
            'nim' => '3012310030',
            'nip' => null,
            'department' => 'informatika',
        ]);
    }
}
