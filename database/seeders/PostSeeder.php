<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Post;
use App\Models\Comment;
use App\Models\Like;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get first user from database
        $user = User::first();
        
        if (!$user) {
            $this->command->error('No users found! Please create a user first.');
            return;
        }

        $this->command->info("Creating sample posts for user: {$user->name} (ID: {$user->id})");

        $samplePosts = [
            [
                'title' => 'My First Post',
                'content' => 'Hello everyone! 👋 This is my first post on Chat-mini-zone. Excited to connect with all of you!',
                'visibility' => 'public',
                'post_type' => 'text',
            ],
            [
                'title' => 'Project Completed',
                'content' => 'Just finished working on an amazing project. Feeling accomplished! 💪 #productivity',
                'visibility' => 'public',
                'post_type' => 'text',
            ],
            [
                'title' => 'Good Morning',
                'content' => 'Good morning! ☀️ Starting the day with a cup of coffee and positive vibes.',
                'visibility' => 'public',
                'post_type' => 'text',
            ],
            [
                'title' => 'Personal Note',
                'content' => 'This is a private note to myself. Remember to stay focused and keep learning! 📚',
                'visibility' => 'private',
                'post_type' => 'text',
            ],
            [
                'title' => 'Thank You Followers',
                'content' => 'For my followers: Thank you all for the support! You guys are amazing! ❤️',
                'visibility' => 'followers',
                'post_type' => 'text',
            ],
            [
                'title' => 'Weekend Plans',
                'content' => 'Weekend vibes! 🎉 Time to relax and recharge. What are your plans?',
                'visibility' => 'public',
                'post_type' => 'text',
            ],
            [
                'title' => 'Working Late',
                'content' => 'Working late tonight on something special. Stay tuned! 🚀',
                'visibility' => 'public',
                'post_type' => 'text',
            ],
            [
                'title' => 'Grateful Moment',
                'content' => 'Grateful for all the opportunities that came my way. Here\'s to more growth! 🌱',
                'visibility' => 'public',
                'post_type' => 'text',
            ],
        ];

        foreach ($samplePosts as $postData) {
            $post = Post::create([
                'user_id' => $user->id,
                'title' => $postData['title'],
                'content' => $postData['content'],
                'post_type' => $postData['post_type'],
                'visibility' => $postData['visibility'],
                'like_count' => rand(0, 15),
                'comments_count' => rand(0, 5),
                'shares_count' => rand(0, 3),
            ]);

            $this->command->info("✓ Created post #{$post->id}: {$post->title}");
        }

        $this->command->info("✅ Successfully created " . count($samplePosts) . " sample posts!");
    }
}
