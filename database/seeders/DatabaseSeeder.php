<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\User;
use App\Models\Cafe;
use App\Models\Branch;
use App\Models\TableType;
use App\Models\Table;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::create(['name' => 'Admin']);
        $managerRole = Role::create(['name' => 'Manager']);
        $staffRole = Role::create(['name' => 'Staff']);
        $customerRole = Role::create(['name' => 'Customer']);

        $cafe = Cafe::create([
            'name' => 'Kopi Kenangan',
            'description' => 'Kopi nikmat nyaman diminum.'
        ]);

        $branch1 = Branch::create([
            'cafe_id' => $cafe->id,
            'name' => 'Kopi Kenangan Paskal',
            'address' => 'Jl. Pasir Kaliki No. 12',
            'city' => 'Bandung',
            'opening_time' => '08:00:00',
            'closing_time' => '22:00:00',
        ]);

        $branch2 = Branch::create([
            'cafe_id' => $cafe->id,
            'name' => 'Kopi Kenangan Dago',
            'address' => 'Jl. Ir. H. Juanda No. 45',
            'city' => 'Bandung',
            'opening_time' => '09:00:00',
            'closing_time' => '23:00:00',
        ]);

        // 4. Seed Table Types
        $regular = TableType::create(['name' => 'Regular']);
        $semi = TableType::create(['name' => 'Semi outdoor']);
        $outdoor = TableType::create(['name' => 'Outdoor']);
        $outdoor = TableType::create(['name' => 'VIP']);

        Table::create([
            'branch_id' => $branch1->id,
            'table_type_id' => $semi->id,
            'number' => 'S01',
            'capacity' => 4,
            'status' => 'available'
        ]);
        Table::create([
            'branch_id' => $branch1->id,
            'table_type_id' => $regular->id,
            'number' => 'R01',
            'capacity' => 2,
            'status' => 'available'
        ]);

        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('123123'),
            'phone' => '08123456789',
            'role_id' => $adminRole->id,
        ]);

        User::create([
            'name' => 'Shafa Naura',
            'email' => 'shafa@gmail.com',
            'password' => Hash::make('123123'),
            'phone' => '08987654321',
            'role_id' => $customerRole->id,
        ]);

        User::create([
            'name' => 'Nommi',
            'email' => 'nommi@gmail.com',
            'password' => Hash::make('123123'),
            'phone' => '08555444333',
            'role_id' => $staffRole->id,
            'branch_id' => $branch1->id,
        ]);
    }
}