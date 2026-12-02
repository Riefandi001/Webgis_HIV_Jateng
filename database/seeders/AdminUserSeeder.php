<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@jateng-hiv.test'],
            [
                'name' => 'Admin Dinkes Jawa Tengah',
                'password' => 'password123',
            ],
        );

        $admin->forceFill(['is_admin' => true])->save();
    }
}
