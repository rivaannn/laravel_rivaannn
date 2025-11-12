<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Hospital;
use App\Models\Patient;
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
        // Buat user untuk login dengan username
        User::create([
            'name' => 'Admin',
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);

        // Buat data rumah sakit di Bandung
        $hospital1 = Hospital::create([
            'name' => 'RS Hasan Sadikin',
            'address' => 'Jl. Pasteur No. 38, Bandung',
            'email' => 'info@rshs.or.id',
            'phone' => '022-2034953',
        ]);

        $hospital2 = Hospital::create([
            'name' => 'RS Advent Bandung',
            'address' => 'Jl. Cihampelas No. 161, Bandung',
            'email' => 'info@adventist.or.id',
            'phone' => '022-2032386',
        ]);

        $hospital3 = Hospital::create([
            'name' => 'RS Santo Borromeus',
            'address' => 'Jl. Ir. H. Juanda No. 100, Bandung',
            'email' => 'info@rsborromeus.com',
            'phone' => '022-2552000',
        ]);

        // Buat data pasien untuk hospital 1
        Patient::create([
            'name' => 'Budi Santoso',
            'address' => 'Jl. Dago No. 10, Bandung',
            'phone' => '081234567890',
            'hospital_id' => $hospital1->id,
        ]);

        Patient::create([
            'name' => 'Siti Nurhaliza',
            'address' => 'Jl. Setiabudi No. 25, Bandung',
            'phone' => '081234567891',
            'hospital_id' => $hospital1->id,
        ]);

        // Buat data pasien untuk hospital 2
        Patient::create([
            'name' => 'Ahmad Dhani',
            'address' => 'Jl. Buah Batu No. 15, Bandung',
            'phone' => '081234567892',
            'hospital_id' => $hospital2->id,
        ]);

        Patient::create([
            'name' => 'Dewi Lestari',
            'address' => 'Jl. Sukajadi No. 8, Bandung',
            'phone' => '081234567893',
            'hospital_id' => $hospital2->id,
        ]);

        // Buat data pasien untuk hospital 3
        Patient::create([
            'name' => 'Rina Susanti',
            'address' => 'Jl. Cibaduyut No. 12, Bandung',
            'phone' => '081234567894',
            'hospital_id' => $hospital3->id,
        ]);
    }
}
