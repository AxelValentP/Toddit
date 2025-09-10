<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Comment;
use App\Models\CommentLike;
use App\Models\Image;
use App\Models\Like;
use App\Models\Post;
use App\Models\Reply;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Nonaktifkan foreign key checks untuk truncate
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Kosongkan tabel sebelum seeding
        User::truncate();
        Topic::truncate();
        Post::truncate();
        Image::truncate();
        Comment::truncate();
        Reply::truncate();
        Like::truncate();
        CommentLike::truncate();
        DB::table('post_topic')->truncate();
        DB::table('user_followers')->truncate();

        // Aktifkan kembali
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // --- 1. Buat Data Dasar ---
        $this->command->info('Creating basic data (Users & Topics)...');
        $users = User::factory(20)->create();
        $topics = Topic::factory(10)->create();

        // --- 2. Buat Post, Images, dan hubungkan ke Topics ---
        $this->command->info('Creating Posts and their relations (Images, Topics)...');
        Post::factory(50)->create()->each(function ($post) use ($users, $topics) {
            // Lampirkan 1-3 topic secara acak ke setiap post
            $post->topics()->attach(
                $topics->random(rand(1, 3))->pluck('id')->toArray()
            );

            // Buat 1-4 image untuk setiap post
            Image::factory(rand(1, 4))->create([
                'post_id' => $post->id,
            ]);
        });

        $posts = Post::all();

        // --- 3. Buat Comments dan Replies ---
        $this->command->info('Creating Comments and Replies...');
        foreach ($posts as $post) {
            // Buat 0-10 comment untuk setiap post
            Comment::factory(rand(0, 10))->create([
                'post_id' => $post->id,
                'user_id' => $users->random()->id,
            ]);
        }

        $comments = Comment::all();
        foreach ($comments as $comment) {
            // Buat 0-5 reply untuk setiap comment
             Reply::factory(rand(0, 5))->create([
                'comment_id' => $comment->id,
                'user_id' => $users->random()->id,
            ]);
        }

        // --- 4. Buat Likes (untuk Post dan Comment) ---
        $this->command->info('Creating Likes for Posts and Comments...');
        foreach ($posts as $post) {
            $likers = $users->random(rand(0, $users->count())); // User yang akan me-like
            foreach ($likers as $liker) {
                Like::create([
                    'post_id' => $post->id,
                    'user_id' => $liker->id,
                ]);
            }
            // Update likes_count di post
            $post->update(['likes_count' => $post->likes()->count()]);
        }

        foreach ($comments as $comment) {
            $likers = $users->random(rand(0, 5)); // User yang akan me-like comment
            foreach ($likers as $liker) {
                CommentLike::create([
                    'comment_id' => $comment->id,
                    'user_id' => $liker->id,
                ]);
            }
        }

        // --- 5. Buat Relasi Follower ---
        $this->command->info('Creating Follower relationships...');
        foreach ($users as $user) {
            $usersToFollow = $users->random(rand(0, 10));
            foreach ($usersToFollow as $userToFollow) {
                // Pastikan user tidak mem-follow diri sendiri
                if ($user->id !== $userToFollow->id) {
                    $user->following()->attach($userToFollow->id);
                }
            }
        }

        $this->command->info('Database seeding completed successfully! 🎉');
    }
}