<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;

class DatabaseSeeder extends DynamicModelSeeder
{
    public function run(): void
    {
        // User::factory(10)->create();
        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        $this->runForModel(User::class, 100);

        // $this->runForModel(Category::class, 10);

        $this->runForModel(Post::class, 50);
        
        // Artisan::call('passport:client --personal');

          Artisan::call('passport:client', [
            '--personal' => true,
            '--name' => 'Personal Access Client'
        ]);

    }
}
