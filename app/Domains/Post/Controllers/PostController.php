<?php

namespace App\Domains\Post\Controllers;

use App\Domains\Post\Actions\CreatePostAction;
use App\Domains\Post\Actions\GetAllPostsAction;
use App\Domains\Post\DTO\CreatePostDTO;
use App\Domains\Post\Requests\CreatePostRequest;
use App\Domains\Post\Services\PostService;
use App\Http\Controllers\Controller;

class PostController extends Controller
{
    public function getAllPosts(
        GetAllPostsAction $action
    )
    {
        return $action->execute();
    }

    public function store(
        CreatePostRequest $request,
        CreatePostAction $action
    ) {

        $dto = CreatePostDTO::fromRequest($request);

        return $action->execute($dto);
    }
}
