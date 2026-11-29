<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use InvalidArgumentException;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $email = config('services.webgis_admin.email');
        $password = config('services.webgis_admin.password');

        if (blank($email) && blank($password)) {
            return;
        }

        if (! is_string($email) || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            throw new InvalidArgumentException('WEBGIS_ADMIN_EMAIL harus berisi alamat email yang valid.');
        }

        if (! is_string($password) || strlen($password) < 12) {
            throw new InvalidArgumentException('WEBGIS_ADMIN_PASSWORD harus memiliki minimal 12 karakter.');
        }

        $admin = User::query()->firstOrNew(['email' => $email]);
        $admin->name = 'Administrator';
        $admin->password = $password;
        $admin->is_admin = true;
        $admin->save();
    }
}
