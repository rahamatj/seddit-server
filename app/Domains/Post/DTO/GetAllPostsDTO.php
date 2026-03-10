<?php

namespace App\Domains\Post\DTO;

class GetAllPostsDTO
{
    public function __construct(
        public $title,
        public $content,
    )
    {}

    public static function fromRequest($request)
    {
        return new self(
            $request->title,
            $request->content,
        );
    }
}
