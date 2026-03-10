<?php

namespace App\Domains\Post\Repositories;

use App\Domains\Post\Models\Post;

class PostRepository implements Contracts\PostRepositoryInterface
{

    public function getAllPosts()
    {
//        dd(Post::all());

        return Post::all();
    }

    public function create($data)
    {
        return Post::create($data);
    }
}
