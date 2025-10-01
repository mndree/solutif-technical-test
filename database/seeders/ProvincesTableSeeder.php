<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProvincesTableSeeder extends Seeder
{
	public function run(): void
	{
		$now = now();
		DB::table('provinces')->insert([
			['id' => (string) Str::uuid(), 'code' => '11', 'name' => 'Aceh', 'created_at' => $now, 'updated_at' => $now],
			['id' => (string) Str::uuid(), 'code' => '31', 'name' => 'DKI Jakarta', 'created_at' => $now, 'updated_at' => $now],
			['id' => (string) Str::uuid(), 'code' => '32', 'name' => 'Jawa Barat', 'created_at' => $now, 'updated_at' => $now],
			['id' => (string) Str::uuid(), 'code' => '33', 'name' => 'Jawa Tengah', 'created_at' => $now, 'updated_at' => $now],
			['id' => (string) Str::uuid(), 'code' => '34', 'name' => 'DI Yogyakarta', 'created_at' => $now, 'updated_at' => $now],
			['id' => (string) Str::uuid(), 'code' => '35', 'name' => 'Jawa Timur', 'created_at' => $now, 'updated_at' => $now],
		]);
	}
}


