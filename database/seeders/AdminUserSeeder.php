<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where('slug', 'admin')->first();

        $user = User::firstOrNew(['email' => 'admin@pateplumas.com']);
        $user->name              = 'Administrador';
        $user->password          = 'Admin.123';
        $user->role_id           = $adminRole?->id;
        $user->active            = true;
        $user->email_verified_at = now();
        $user->save();
    }
}
