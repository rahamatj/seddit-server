<?php

namespace App\Domains\Post\Actions;

use App\Domains\Post\DTO\CreatePostDTO;
use App\Domains\Post\Services\PostService;

class CreatePostAction
{
    public function __construct(
        protected PostService $userService
    ) {}

    public function execute(CreatePostDTO $dto)
    {
        return $this->userService->createUser([
            'name' => $dto->name,
            'email' => $dto->email,
            'password' => $dto->password
        ]);
    }
}
