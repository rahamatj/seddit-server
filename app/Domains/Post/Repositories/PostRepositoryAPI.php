<?php

namespace App\Domains\Post\Repositories;

use App\Domains\Post\Models\Post;

class PostRepositoryAPI implements Contracts\PostRepositoryInterface
{

    public function getAllPosts()
    {
        return Post::all();
    }

    public function create($data)
    {
        return Post::create($data);
    }
}
