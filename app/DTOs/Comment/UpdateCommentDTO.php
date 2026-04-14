<?php

declare(strict_types=1);

namespace App\DTOs\Comment;

readonly class UpdateCommentDTO
{


    public function __construct( public ?string $body)
    {

    }

    public static function fromRequest($request): self
    {
        return new self(
            // map request fields here
            $request->input('body')
        );
    }
}