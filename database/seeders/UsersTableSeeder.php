<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UsersTableSeeder extends Seeder
{
	public function run(): void
	{
		$now = now();
		$adminRoleId = DB::table('roles')->where('name', 'admin')->value('id');
		$salesRoleId = DB::table('roles')->where('name', 'user')->value('id');

		$users = [
			[
				'id' => (string) Str::uuid(),
				'role_id' => $adminRoleId,
				'name' => 'Administrator',
				'email' => 'admin@example.com',
				'password' => Hash::make('password'),
				'created_at' => $now,
				'updated_at' => $now,
			],
			[
				'id' => (string) Str::uuid(),
				'role_id' => $salesRoleId,
				'name' => 'User One',
				'email' => 'user1@example.com',
				'password' => Hash::make('password'),
				'created_at' => $now,
				'updated_at' => $now,
			],
			[
				'id' => (string) Str::uuid(),
				'role_id' => $salesRoleId,
				'name' => 'User Two',
				'email' => 'user2@example.com',
				'password' => Hash::make('password'),
				'created_at' => $now,
				'updated_at' => $now,
			],
		];

		DB::table('users')->insert($users);
	}
}


