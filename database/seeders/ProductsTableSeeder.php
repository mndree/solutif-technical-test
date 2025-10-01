<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductsTableSeeder extends Seeder
{
	/**
	 * Run the database seeds.
	 */
	public function run(): void
	{
		$now = now();
		$products = [
			['id' => (string) Str::uuid(), 'code' => 'PRD-001', 'name' => 'Basic Package', 'price' => 100000, 'created_at' => $now, 'updated_at' => $now],
			['id' => (string) Str::uuid(), 'code' => 'PRD-002', 'name' => 'Standard Package', 'price' => 250000, 'created_at' => $now, 'updated_at' => $now],
			['id' => (string) Str::uuid(), 'code' => 'PRD-003', 'name' => 'Premium Package', 'price' => 500000, 'created_at' => $now, 'updated_at' => $now],
			['id' => (string) Str::uuid(), 'code' => 'PRD-004', 'name' => 'Consulting Hour', 'price' => 75000, 'created_at' => $now, 'updated_at' => $now],
			['id' => (string) Str::uuid(), 'code' => 'PRD-005', 'name' => 'Support Plan', 'price' => 150000, 'created_at' => $now, 'updated_at' => $now],
			['id' => (string) Str::uuid(), 'code' => 'PRD-006', 'name' => 'Implementation', 'price' => 350000, 'created_at' => $now, 'updated_at' => $now],
		];

		DB::table('products')->insert($products);
	}
}


