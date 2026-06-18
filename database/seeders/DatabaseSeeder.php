<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $users = [
            ['name' => 'John Doe', 'email' => 'john@example.com'],
            ['name' => 'Jane Smith', 'email' => 'jane@example.com'],
            ['name' => 'Alex Rivera', 'email' => 'alex@example.com'],
            ['name' => 'Sophia Chen', 'email' => 'sophia@example.com'],
        ];

        $createdUsers = [];
        foreach ($users as $userData) {
            $user = User::factory()->create([
                'name' => $userData['name'],
                'email' => $userData['email'],
                'password' => bcrypt('password'),
            ]);

            \App\Models\UserStatus::create([
                'user_id' => $user->id,
                'is_online' => false,
                'last_seen' => now()->subMinutes(rand(5, 60)),
            ]);

            $createdUsers[] = $user;
        }

        // Seed some sample groups
        if (count($createdUsers) >= 3) {
            $chatService = app(\App\Services\ChatService::class);
            
            // Create group 1: Project Alpha (John, Jane, Alex)
            $chatService->createGroup(
                'Project Alpha 🚀', 
                [$createdUsers[0]->id, $createdUsers[1]->id, $createdUsers[2]->id], 
                $createdUsers[0]->id
            );

            // Create group 2: General Chat (All users)
            $chatService->createGroup(
                'General Chat 💬', 
                array_column($createdUsers, 'id'), 
                $createdUsers[1]->id
            );
        }
    }
}
