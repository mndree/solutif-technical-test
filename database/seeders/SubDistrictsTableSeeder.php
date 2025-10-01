<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SubDistrictsTableSeeder extends Seeder
{
	public function run(): void
	{
		$now = now();
		$ids = [
			'327312' => DB::table('districts')->where('code', '327312')->value('id'), // Bekasi Selatan
			'327313' => DB::table('districts')->where('code', '327313')->value('id'), // Bekasi Barat
			'327504' => DB::table('districts')->where('code', '327504')->value('id'), // Sukmajaya
			'317404' => DB::table('districts')->where('code', '317404')->value('id'), // Kebayoran Baru
			'357806' => DB::table('districts')->where('code', '357806')->value('id'), // Rungkut
		];

		DB::table('sub_districts')->insert(array_values(array_filter([
			$ids['327312'] ? ['id' => (string) Str::uuid(), 'district_id' => $ids['327312'], 'code' => '3273121001', 'name' => 'Jaka Setia', 'postal_code' => '17147', 'created_at' => $now, 'updated_at' => $now] : null,
			$ids['327313'] ? ['id' => (string) Str::uuid(), 'district_id' => $ids['327313'], 'code' => '3273131002', 'name' => 'Kota Baru', 'postal_code' => '17134', 'created_at' => $now, 'updated_at' => $now] : null,
			$ids['327504'] ? ['id' => (string) Str::uuid(), 'district_id' => $ids['327504'], 'code' => '3275041001', 'name' => 'Abadijaya', 'postal_code' => '16417', 'created_at' => $now, 'updated_at' => $now] : null,
			$ids['317404'] ? ['id' => (string) Str::uuid(), 'district_id' => $ids['317404'], 'code' => '3174041001', 'name' => 'Selong', 'postal_code' => '12110', 'created_at' => $now, 'updated_at' => $now] : null,
			$ids['357806'] ? ['id' => (string) Str::uuid(), 'district_id' => $ids['357806'], 'code' => '3578061003', 'name' => 'Kali Rungkut', 'postal_code' => '60293', 'created_at' => $now, 'updated_at' => $now] : null,
		])));
	}
}


