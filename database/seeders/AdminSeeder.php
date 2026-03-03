<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Tbl_Role;
use App\Tbl_User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Membuat role Admin (jika belum ada) dan satu user admin default.
     *
     * @return void
     */
    public function run()
    {
        $role = Tbl_Role::where('role_name', 'Admin')->first();
        if (!$role) {
            $role = Tbl_Role::create([
                'role_name'  => 'Admin',
                'group_role' => 'Admin',
            ]);
        }

        $email = env('ADMIN_EMAIL', 'admin@idspeaker.com');
        $password = env('ADMIN_PASSWORD', 'password');

        $exists = Tbl_User::where('email', $email)->first();
        if ($exists) {
            $this->command->info("User dengan email {$email} sudah ada. Update role ke Admin.");
            $exists->update(['role_id' => $role->role_id]);
            return;
        }

        Tbl_User::create([
            'user_id'   => strtoupper(Str::random(10)),
            'user_name' => env('ADMIN_NAME', 'Admin'),
            'fullname'  => env('ADMIN_NAME', 'Administrator'),
            'email'     => $email,
            'phone_number' => env('ADMIN_PHONE', '080000000000'),
            'address'   => null,
            'profession' => null,
            'password'  => Hash::make($password),
            'slug'      => Str::slug(env('ADMIN_NAME', 'admin'), '-'),
            'role_id'   => $role->role_id,
        ]);

        $this->command->info('Admin user dibuat. Email: ' . $email . ' | Password: (dari env ADMIN_PASSWORD atau "password")');
    }
}
