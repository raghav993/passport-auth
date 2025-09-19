<?php

namespace App\Services;

use App\Repositories\Contracts\PostRepositoryInterface;
use App\DTOs\PostDTO;

class PostService
{
    protected $repo;

    public function __construct(PostRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    // Add service layer methods
}
