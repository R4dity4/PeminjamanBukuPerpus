<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        User::factory()->create([
            'name' => 'Admin User', 
            'email' => 'admin@example.com',
        ]);


        \App\Models\books::create([
            'title' => 'Laravel untuk Pemula',
            'author' => 'Taylor Otwell',
            'publisher' => 'Laravel Press',
            'stock' => 5
        ]);

        \App\Models\books::create([
            'title' => 'PHP: The Right Way',
            'author' => 'Josh Lockhart',
            'publisher' => 'O\'Reilly Media',
            'stock' => 3
        ]);

        \App\Models\books::create([
            'title' => 'Clean Code',
            'author' => 'Robert C. Martin',
            'publisher' => 'Prentice Hall',
            'stock' => 2
        ]);

        \App\Models\books::create([
            'title' => 'Design Patterns',
            'author' => 'Gang of Four',
            'publisher' => 'Addison-Wesley',
            'stock' => 4
        ]);

        \App\Models\books::create([
            'title' => 'Buku Habis Stock',
            'author' => 'Test Author',
            'publisher' => 'Test Publisher', 
            'stock' => 0
        ]);
    }
}
