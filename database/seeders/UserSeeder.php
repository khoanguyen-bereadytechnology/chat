<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $user = User::firstOrCreate([
            "name" => config("auth.sa_name"),
            "email" => config("auth.sa_email"),
            "password" => Hash::make(config("auth.sa_pwd"))
        ]);

        $user->syncRoles(['super_admin']);
        $user->syncPermissions(['user.assign-roles', 'user.assign-permissions']);
    }
}
