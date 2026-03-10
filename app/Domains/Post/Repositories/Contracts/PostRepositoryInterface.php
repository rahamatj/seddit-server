<?php

namespace App\Domains\Post\Repositories\Contracts;

interface PostRepositoryInterface
{
    public function getAllPosts();

    public function create($data);
}
