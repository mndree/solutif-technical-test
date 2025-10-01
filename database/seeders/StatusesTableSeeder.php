<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class StatusesTableSeeder extends Seeder
{
	/**
	 * Run the database seeds.
	 */
	public function run(): void
	{
		$now = now();
        $statuses = [
            ['id' => (string) Str::uuid(), 'code' => 'NEW', 'name' => 'New', 'created_at' => $now, 'updated_at' => $now],
            ['id' => (string) Str::uuid(), 'code' => 'CONTACTED', 'name' => 'Contacted', 'created_at' => $now, 'updated_at' => $now],
            ['id' => (string) Str::uuid(), 'code' => 'UNQUALIFIED', 'name' => 'Unqualified', 'created_at' => $now, 'updated_at' => $now],
            ['id' => (string) Str::uuid(), 'code' => 'IN_PROGRESS', 'name' => 'In Progress', 'created_at' => $now, 'updated_at' => $now],
            ['id' => (string) Str::uuid(), 'code' => 'CONVERTED', 'name' => 'Converted', 'created_at' => $now, 'updated_at' => $now],
            ['id' => (string) Str::uuid(), 'code' => 'CLOSED', 'name' => 'Closed', 'created_at' => $now, 'updated_at' => $now],
        ];

        DB::table('statuses')->insert($statuses);
	}
}


