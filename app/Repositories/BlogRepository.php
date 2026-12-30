<?php

namespace App\Repositories;

use App\Helpers\Helper;
use App\Models\Blog;
use App\Repositories\Interfaces\BlogRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Throwable;

class BlogRepository implements BlogRepositoryInterface
{
    /**
     * Get all blogs with filtering and pagination.
     */
    public function getAllBlog(array $filter = []): LengthAwarePaginator
    {
        $allowedPerPage = [10, 25, 50, 100, 200, 500];
        $allowedSorts = ['id', 'created_at', 'updated_at'];

        $perPage = (int) ($filter['per_page'] ?? 10);
        $perPage = in_array($perPage, $allowedPerPage, true) ? $perPage : 10;

        $sort = $filter['sort'] ?? 'created_at';
        $sort = in_array($sort, $allowedSorts, true) ? $sort : 'created_at';

        $direction = strtolower($filter['direction'] ?? 'desc');
        $direction = in_array($direction, ['asc', 'desc'], true) ? $direction : 'desc';

        $query = Blog::query();

        // Search
        $query->when(!empty($filter['search']), function ($query) use ($filter) {
            $keyword = trim($filter['search']);

            $query->where(function ($query) use ($keyword) {
                $query->where('title', 'LIKE', "%{$keyword}%");
            });
        });

        // Filters
        foreach (['status'] as $field) {
            if (array_key_exists($field, $filter) && $filter[$field] !== null && $filter[$field] !== '') {
                $query->where($field, $filter[$field]);
            }
        }

        return $query->with('photo')
            ->orderBy($sort, $direction)
            ->paginate($perPage)
            ->appends($filter);
    }

    /**
     * Create a new blog.
     * @throws Throwable
     */
    public function createBlog(array $data): Blog
    {
        $data = $this->normalizeBlogData($data);
        return DB::transaction(static function () use ($data): Blog {
//            $data['user_id'] = Auth::user()->id;
//            $blog = Blog::query()->create($data);
            $user = Auth::user();
            $blog=$user->blogs()->create($data);
            if (isset($data['photo'])) {
                $path = str_replace('public', 'storage', $data['photo']->store('public/blogs'));
                $blog->photo()->create(['file_path' => $path]);
            }
            return $blog;
        });
    }

    /**
     * Update an existing blog.
     * @throws Throwable
     */
    public function updateBlog(array $data, int $id): Blog
    {
        $data = $this->normalizeBlogData($data);
        return DB::transaction(static function () use ($data, $id): Blog {
            $blog = Blog::query()
                ->lockForUpdate()
                ->findOrFail($id);

            $blog->update($data);
            if (isset($data['photo'])) {
                if ($blog->photo) {
                    Helper::deleteFile($blog->photo);
                    $blog->photo()->delete();
                }
                $path = str_replace('public', 'storage', $data['photo']->store('public/blogs'));
                $blog->photo()->create(['file_path' => $path]);
            }
            return $blog->refresh();
        });
    }

    /**
     * Soft delete a blog.
     * @throws Throwable
     */
    public function destroyBlog(int $id): bool
    {
        return DB::transaction(static function () use ($id): bool {
            $blog = Blog::query()
                ->lockForUpdate()
                ->findOrFail($id);
            if ($blog->photo) {
                Helper::deleteFile($blog->photo->url);
                $blog->photo()->delete();
            }
            return (bool) $blog->delete();
        });
    }

    /**
     * Get blog by ID.
     */
    public function getBlogById(int $id): Blog
    {
        return Blog::query()->with('photo')->findOrFail($id);
    }

    /**
     * Normalize blog boolean and integer fields.
     */
    private function normalizeBlogData(array $data): array
    {
        // Boolean fields
        foreach (['is_admin', 'is_active'] as $field) {
            if (array_key_exists($field, $data)) {
                $data[$field] = match ($data[$field]) {
                    true, 1, '1', 'true' => true,
                    false, 0, '0', 'false' => false,
                    null, '' => null,
                    default => throw new \InvalidArgumentException(
                        "Invalid value for {$field}"
                    ),
                };
            }
        }

        // Gender field
        if (array_key_exists('gender', $data)) {
            $data['gender'] = match ($data['gender']) {
                null, '' => null,
                '0', 0 => 0,
                '1', 1 => 1,
                default => $data['gender'],
            };
        }

        return $data;
    }

    public function getBlogBySlug(string $slug): Blog
    {
        return Blog::query()->with('photo')
            ->where('slug', $slug)
            ->firstOrFail();
    }
}
