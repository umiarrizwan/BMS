<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        // Create admin user if not exists
        User::updateOrCreate(
            ['email' => 'umair@itgenics.pk'], 
            [
                'name' => 'Umair',
                'password' => Hash::make('12345678'), 
                'role' => 'admin', // set role to admin
            ]
        );

        $this->command->info('Admin user created/updated successfully!');
    }
}
