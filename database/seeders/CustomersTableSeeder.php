<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CustomersTableSeeder extends Seeder
{
	public function run(): void
	{
		$now = now();
		$provinceId = DB::table('provinces')->where('code', '32')->value('id');
		$cityId = DB::table('cities')->where('code', '3273')->value('id');
		$districtId = DB::table('districts')->where('code', '327312')->value('id');
		$subDistrictId = DB::table('sub_districts')->where('code', '3273121001')->value('id');

		$customers = [
			[
				'id' => (string) Str::uuid(),
				'name' => 'PT Maju Jaya',
				'address' => 'Jl. Contoh No. 123',
				'province_id' => $provinceId,
				'city_id' => $cityId,
				'district_id' => $districtId,
				'sub_district_id' => $subDistrictId,
				'postal_code' => '17147',
				'created_at' => $now,
				'updated_at' => $now,
			],
			[
				'id' => (string) Str::uuid(),
				'name' => 'CV Sinar Terang',
				'address' => 'Jl. Mawar No. 45',
				'province_id' => $provinceId,
				'city_id' => $cityId,
				'district_id' => $districtId,
				'sub_district_id' => $subDistrictId,
				'postal_code' => '17147',
				'created_at' => $now,
				'updated_at' => $now,
			],
			[
				'id' => (string) Str::uuid(),
				'name' => 'PT Nusantara Abadi',
				'address' => 'Jl. Melati No. 8',
				'province_id' => $provinceId,
				'city_id' => $cityId,
				'district_id' => $districtId,
				'sub_district_id' => $subDistrictId,
				'postal_code' => '17147',
				'created_at' => $now,
				'updated_at' => $now,
			],
		];

		DB::table('customers')->insert($customers);
	}
}


