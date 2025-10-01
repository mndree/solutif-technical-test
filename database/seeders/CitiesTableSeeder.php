<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CitiesTableSeeder extends Seeder
{
	public function run(): void
	{
		$now = now();
		$ids = [
			'31' => DB::table('provinces')->where('code', '31')->value('id'),
			'32' => DB::table('provinces')->where('code', '32')->value('id'),
			'33' => DB::table('provinces')->where('code', '33')->value('id'),
			'34' => DB::table('provinces')->where('code', '34')->value('id'),
			'35' => DB::table('provinces')->where('code', '35')->value('id'),
		];
		DB::table('cities')->insert(array_values(array_filter([
			$ids['31'] ? ['id' => (string) Str::uuid(), 'province_id' => $ids['31'], 'code' => '3173', 'name' => 'Kota Jakarta Barat', 'created_at' => $now, 'updated_at' => $now] : null,
			$ids['31'] ? ['id' => (string) Str::uuid(), 'province_id' => $ids['31'], 'code' => '3174', 'name' => 'Kota Jakarta Selatan', 'created_at' => $now, 'updated_at' => $now] : null,
			$ids['32'] ? ['id' => (string) Str::uuid(), 'province_id' => $ids['32'], 'code' => '3273', 'name' => 'Kota Bekasi', 'created_at' => $now, 'updated_at' => $now] : null,
			$ids['32'] ? ['id' => (string) Str::uuid(), 'province_id' => $ids['32'], 'code' => '3275', 'name' => 'Kota Depok', 'created_at' => $now, 'updated_at' => $now] : null,
			$ids['35'] ? ['id' => (string) Str::uuid(), 'province_id' => $ids['35'], 'code' => '3578', 'name' => 'Kota Surabaya', 'created_at' => $now, 'updated_at' => $now] : null,
		])));
	}
}


