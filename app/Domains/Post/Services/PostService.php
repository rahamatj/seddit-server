<?php

namespace App\Domains\Post\Services;

use App\Domains\Post\Repositories\Contracts\PostRepositoryInterface;

class PostService
{
    public function __construct(
        protected PostRepositoryInterface $postRepository
    ) {
    }

    public function getAllPosts()
    {
        return $this->postRepository->getAllPosts();
    }

    public function createUser($data)
    {
        return $this->postRepository->create($data);
    }
}
