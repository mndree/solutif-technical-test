<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LeadsTableSeeder extends Seeder
{
	public function run(): void
	{
		$now = now();
		$userId = DB::table('users')->where('email', 'sales1@example.com')->value('id')
			?? DB::table('users')->where('email', 'admin@example.com')->value('id');
		$statusId = DB::table('statuses')->where('code', 'NEW')->value('id');

		$leads = [];
		$customerIds = DB::table('customers')->pluck('id')->all();
		$codes = ['NEW', 'CONTACTED', 'QUALIFIED', 'PROPOSAL', 'NEGOTIATION'];
		$statusMap = DB::table('statuses')->whereIn('code', $codes)->pluck('id', 'code');

		for ($i = 1; $i <= 10; $i++) {
			$leadId = (string) Str::uuid();
			$code = 'LEAD-' . now()->format('Ymd') . '-' . str_pad((string) $i, 3, '0', STR_PAD_LEFT);
			$pick = $codes[array_rand($codes)];
			$leads[] = [
				'id' => $leadId,
				'code' => $code,
				'user_id' => $userId,
				'status_id' => $statusMap[$pick] ?? $statusId,
				'name' => 'Lead #' . $i,
				'description' => 'Auto generated lead ' . $i,
				'created_at' => $now,
				'updated_at' => $now,
			];
		}
		DB::table('leads')->insert($leads);

		// Attach customers to first few leads
		$leadIds = DB::table('leads')->orderBy('created_at')->limit(5)->pluck('id');
		$rows = [];
		foreach ($leadIds as $idx => $lid) {
			if (isset($customerIds[$idx])) {
				$rows[] = ['id' => (string) Str::uuid(), 'customer_id' => $customerIds[$idx], 'lead_id' => $lid, 'created_at' => $now, 'updated_at' => $now];
			}
		}
		if ($rows) {
			DB::table('lead_customer')->insert($rows);
		}
	}
}


