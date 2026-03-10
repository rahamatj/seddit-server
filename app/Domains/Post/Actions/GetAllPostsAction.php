<?php

namespace App\Domains\Post\Actions;

use App\Domains\Post\Services\PostService;

class GetAllPostsAction
{
    public function __construct(
        private PostService $service
    ) {}

    public function execute()
    {
        return $this->service->getAllPosts();
    }
}
