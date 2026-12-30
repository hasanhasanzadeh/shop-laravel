<?php
namespace App\Services;

use App\Repositories\BlogRepository;
use App\Services\Repo\InterfaceRepo;
use Exception;
use Illuminate\Pagination\LengthAwarePaginator;

readonly class BlogService implements InterfaceRepo
{
    public function __construct(private BlogRepository $blogRepository)
    {
    }

    public function getAll(array $filter=[]): LengthAwarePaginator
    {
      return $this->blogRepository->getAllBlog($filter);
    }

    public function create($data)
    {
        return $this->blogRepository->createBlog($data);
    }

    /**
     * @throws Exception
     */
    public function update(array $data, $id)
    {
        return $this->blogRepository->updateBlog($data,$id);
    }

    /**
     * @throws Exception
     */
    public function destroy($id): true
    {
        return $this->blogRepository->destroyBlog($id);
    }

    public function find($id)
    {
        return $this->blogRepository->getBlogById($id);
    }

    public function delete($id)
    {
        // TODO: Implement delete() method.
    }

    public function restore($id)
    {
        // TODO: Implement restore() method.
    }
}
