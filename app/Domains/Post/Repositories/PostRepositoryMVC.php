<?php

namespace App\Domains\Post\Repositories;

use App\Domains\Post\Models\Post;

class PostRepositoryMVC implements Contracts\PostRepositoryInterface
{

  public function getAllPosts()
  {
    return view('posts.index', ['posts' => Post::all()]);
  }

  public function create($data)
  {
    return Post::create($data);
  }
}
