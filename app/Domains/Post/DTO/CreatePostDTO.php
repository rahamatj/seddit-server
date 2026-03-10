<?php

namespace App\Domains\Post\DTO;

class CreatePostDTO
{
    public function __construct(
        public $title,
        public $content,
        public $sub_seddit_id,
        public $user_id
    )
    {}

    public static function fromRequest($request)
    {
        return new self(
            $request->title,
            $request->content,
            $request->sub_seddit_id,
            $request->user_id
        );
    }
}
