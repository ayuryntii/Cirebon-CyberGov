<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin Diskominfo
        User::updateOrCreate(
            ['email' => 'admin@diskominfo.go.id'],
            [
                'name' => 'Administrator TTIS Diskominfo',
                'password' => Hash::make('password'),
            ]
        );

        $this->call([
            ExcelDataImportSeeder::class,
            SecurityIssuesAndKecamatanSeeder::class,
            WebVulnerabilityAndUsersSeeder::class,
        ]);
    }
}
