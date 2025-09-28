<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\Role;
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
        // Category
        Category::factory()->sequence(
            [ 'name' => 'Divertissement' ],
            [ 'name' => 'Technologie' ],
            [ 'name' => 'Sport' ],
            [ 'name' => 'Actualités' ],
            [ 'name' => 'Fait divers' ],
            [ 'name' => 'Esport' ],

        ) -> count(6) ->create();

        // Role
        Role::factory()
            ->sequence(['name' => 'user'], ['name' => 'admin'])
            ->has(User::factory()
                ->has(Post::factory()->count(10))
                ->count(6))
            ->count(2)
            ->create();
        
    }
}
