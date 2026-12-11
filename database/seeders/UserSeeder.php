<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Enums\RoleEnum;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $role = Role::where(
            'name',
            RoleEnum::SUPER_ADMIN->value
        )->first();

        User::updateOrCreate(
            ['email'=>'admin@eticketing.test'],
            [
                'role_id'=>$role->id,
                'name'=>'Super Administrator',
                'password'=>Hash::make('password'),
                'phone'=> '081234567891'

            ]
        );
    }
}
