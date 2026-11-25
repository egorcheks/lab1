<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Category;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        
        Role::create(['name' => 'Администратор']);
        Role::create(['name' => 'Журналист']);
        Role::create(['name' => 'Читатель']);

        
        Category::create(['name' => 'Наука']);
        Category::create(['name' => 'Технологии']);
        Category::create(['name' => 'Спорт']);

        $adminRole = Role::where('name', 'Администратор')->first();
        \App\Models\User::create([
            'login' => 'admin',
            'password' => \Illuminate\Support\Facades\Hash::make('admin123'), // Пароль: admin123
            'role_id' => $adminRole->id,
        ]);
    }
}