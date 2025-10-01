<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DistrictsTableSeeder extends Seeder
{
	public function run(): void
	{
		$now = now();
		$cityBekasi = DB::table('cities')->where('code', '3273')->value('id');
		$cityDepok = DB::table('cities')->where('code', '3275')->value('id');
		$cityJktSel = DB::table('cities')->where('code', '3174')->value('id');
		$citySby = DB::table('cities')->where('code', '3578')->value('id');

		DB::table('districts')->insert(array_values(array_filter([
			$cityBekasi ? ['id' => (string) Str::uuid(), 'city_id' => $cityBekasi, 'code' => '327312', 'name' => 'Bekasi Selatan', 'created_at' => $now, 'updated_at' => $now] : null,
			$cityBekasi ? ['id' => (string) Str::uuid(), 'city_id' => $cityBekasi, 'code' => '327313', 'name' => 'Bekasi Barat', 'created_at' => $now, 'updated_at' => $now] : null,
			$cityDepok ? ['id' => (string) Str::uuid(), 'city_id' => $cityDepok, 'code' => '327504', 'name' => 'Sukmajaya', 'created_at' => $now, 'updated_at' => $now] : null,
			$cityJktSel ? ['id' => (string) Str::uuid(), 'city_id' => $cityJktSel, 'code' => '317404', 'name' => 'Kebayoran Baru', 'created_at' => $now, 'updated_at' => $now] : null,
			$citySby ? ['id' => (string) Str::uuid(), 'city_id' => $citySby, 'code' => '357806', 'name' => 'Rungkut', 'created_at' => $now, 'updated_at' => $now] : null,
		])));
	}
}


