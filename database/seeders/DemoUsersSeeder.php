<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUsersSeeder extends Seeder
{
	/**
	 * Run the database seeds.
	 */
	public function run(): void
	{
		User::updateOrCreate(
			['email' => 'instructor@example.com'],
			[
				'name' => 'Instructor',
				'password' => Hash::make('password'),
				'role' => 'instructor',
			]
		);

		User::updateOrCreate(
			['email' => 'student@example.com'],
			[
				'name' => 'Student',
				'password' => Hash::make('password'),
				'role' => 'student',
			]
		);
	}
}
