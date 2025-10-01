<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Base dictionaries
        $this->call([
            RolesTableSeeder::class,
            StatusesTableSeeder::class,
            ProductsTableSeeder::class,
        ]);

        // Locations hierarchy
        $this->call([
            ProvincesTableSeeder::class,
            CitiesTableSeeder::class,
            DistrictsTableSeeder::class,
            SubDistrictsTableSeeder::class,
        ]);

        // Users
        $this->call([
            UsersTableSeeder::class,
        ]);

        // Customers and related
        $this->call([
            CustomersTableSeeder::class,
            CustomerPhonesTableSeeder::class,
        ]);

        // Leads and pivots
        $this->call([
            LeadsTableSeeder::class,
            PivotsTableSeeder::class,
        ]);
    }
}
