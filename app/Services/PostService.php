<?php

namespace App\Services;

use App\DTOs\Post\CreatePostDTO;
use App\DTOs\Post\UpdatePostDTO;
use App\Models\Post;
use Illuminate\Support\Str;

class PostService
{
    public function __construct()
    {
        //
    }

    public function getAllPost($perPage = 10)
    {
        return Post::with('user')->latest()->paginate($perPage);
    }

   public function createPost(CreatePostDTO $dto)
    {
        $user = auth()->user();

        if (!$user) {
            throw new \Exception("ইউজার লগইন করা নেই।");
        }

        return $user->posts()->create([
            'title'   => $dto->title,
            'content' => $dto->content,
            'slug'    => Str::slug($dto->title),
        ]);
    }
    public function updatePost(UpdatePostDTO $dto, Post $post)
    {
    // ১. চেক করুন এই পোস্টটি বর্তমান ইউজারের কি না
        if ($post->user_id !== auth()->id()) {
            abort(403, 'আপনি এই পোস্টটি আপডেট করার অধিকার রাখেন না।');
        }

        // ২. আপডেট লজিক
        $post->update([
            'title' => $dto->title,
            'content' => $dto->content,
            'slug' => Str::slug($dto->title),
        ]);
        
        return $post;
    }
}