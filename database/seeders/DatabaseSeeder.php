<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;   // <-- importar a model Role
use App\Models\User;   // <-- importar a model User

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seed as roles
        Role::create(['name' => 'admin', 'level' => 3]);
        Role::create(['name' => 'support', 'level' => 2]);
        Role::create(['name' => 'user', 'level' => 1]);

        // Cria usuários de teste
        User::factory(10)->create();
    }
}