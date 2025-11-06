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

        // create or update an example user (nomor_telp used as login)
        \App\Models\User::updateOrCreate(
            ['nomor_telp' => '081234567890'],
            [
                'nama' => 'Test User',
                'tempat_lahir' => 'Jakarta',
                'tanggal_lahir' => now()->subYears(25)->toDateString(),
                'alamat' => 'Jl. Contoh No.1',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
            ]
        );

        // seed example products
        $this->call([
            \Database\Seeders\ProductSeeder::class,
        ]);
    }
}
