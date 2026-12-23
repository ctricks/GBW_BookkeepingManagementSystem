<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        // Truncate tables
        \App\Models\User::truncate();
        // Add other tables here

        Schema::enableForeignKeyConstraints();

        \App\Models\User::factory()->create([
            'name' => 'Admin',
            'email' => 'testadmin@gmail.com',
            'password' => bcrypt('1234'),
        ])->assignRole('admin');

        // \App\Models\User::factory()->create([
        //     'name' => 'SystemAdmin',
        //     'email' => 'gbwsystem@gmail.com',
        //     'password' => '$2a$12$wbWwLmYmICAZJT/CI/T8I.cOvSllAeGLu1kFnW5T5avlYG9FTj3wS',
        // ])->assignRole('admin');

        // \App\Models\User::factory()->create([
        //     'name' => 'User',
        //     'email' => 'testuser@gmail.com',
        //     'password' => bcrypt('p$ssw#rd'),
        // ])->assignRole('user');

        \App\Models\User::factory()->create([
            'name' => 'User',
            'email' => 'testvendor@gmail.com',
            'password' => bcrypt('1234'),
        ])->assignRole('vendor');

        // Execute raw SQL - For Desktop Application Access. -GBW@2027
        $sql = "insert into users(name,email,password,mode,remember_token,created_at,updated_at) values('SystemAdmin','gbwsystem@gmail.com','\$2a\$12\$wbWwLmYmICAZJT/CI/T8I.cOvSllAeGLu1kFnW5T5avlYG9FTj3wS','dark','@27',SYSDATETIME(),SYSDATETIME())";
        DB::unprepared($sql);
        
    }
}
