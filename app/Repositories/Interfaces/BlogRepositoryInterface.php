<?php

namespace App\Repositories\Interfaces;

use App\Models\Blog;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface BlogRepositoryInterface
{
    public function getAllBlog(array $filter = []): LengthAwarePaginator;

    public function createBlog(array $data): Blog;

    public function updateBlog(array $data, int $id): Blog;

    public function destroyBlog(int $id): bool;

    public function getBlogById(int $id): Blog;

    public function getBlogBySlug(string $slug): Blog;
}
