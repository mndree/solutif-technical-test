<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RolesTableSeeder extends Seeder
{
	/**
	 * Run the database seeds.
	 */
	public function run(): void
	{
		$now = now();
		$roles = [
			['id' => (string) Str::uuid(), 'name' => 'admin', 'created_at' => $now, 'updated_at' => $now],
			['id' => (string) Str::uuid(), 'name' => 'user', 'created_at' => $now, 'updated_at' => $now],
		];

		DB::table('roles')->insert($roles);
	}
}


