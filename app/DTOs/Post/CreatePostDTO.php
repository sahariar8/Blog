<?php

declare(strict_types=1);

namespace App\DTOs\Post;

readonly class CreatePostDTO
{


    public function __construct(
        public string $title,
        public string $content
       
    )
    {
    }

    public static function fromRequest($request): self
    {
        return new self(
            $request->input('title'),
            $request->input('content'),
        );
    }
}