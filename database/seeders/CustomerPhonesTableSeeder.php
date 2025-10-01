<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CustomerPhonesTableSeeder extends Seeder
{
	public function run(): void
	{
		$now = now();
		$customers = DB::table('customers')->pluck('id', 'name');
		$rows = [];
		foreach ($customers as $name => $id) {
			$rows[] = ['id' => (string) Str::uuid(), 'customer_id' => $id, 'phone_number' => '0812' . rand(1000000, 9999999), 'created_at' => $now, 'updated_at' => $now];
			$rows[] = ['id' => (string) Str::uuid(), 'customer_id' => $id, 'phone_number' => '021' . rand(100000, 999999), 'created_at' => $now, 'updated_at' => $now];
		}
		if ($rows) {
			DB::table('customer_phones')->insert($rows);
		}
	}
}


