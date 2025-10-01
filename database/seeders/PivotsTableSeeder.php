<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PivotsTableSeeder extends Seeder
{
	public function run(): void
	{
		$now = now();
		$leadIds = DB::table('leads')->pluck('id')->all();
		$productIds = DB::table('products')->pluck('id')->all();
		$rows = [];
		foreach ($leadIds as $lid) {
			$pick = array_rand($productIds);
			$rows[] = ['id' => (string) Str::uuid(), 'lead_id' => $lid, 'product_id' => $productIds[$pick], 'created_at' => $now, 'updated_at' => $now];
		}
		if ($rows) {
			DB::table('lead_product')->insert($rows);
		}
	}
}


