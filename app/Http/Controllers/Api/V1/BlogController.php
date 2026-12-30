<?php

namespace App\Http\Controllers\Api\V1;

use App\Helpers\ApiResponse;
use App\Http\ApiRequests\Blog\StoreApiRequest;
use App\Http\ApiRequests\Blog\UpdateApiRequest;
use App\Http\Controllers\Controller;
use App\Http\Resources\Blog\BlogCollection;
use App\Http\Resources\Blog\BlogResource;
use App\Services\BlogService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function __construct(readonly private BlogService $blogService)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $blogs = $this->blogService->getAll($request->toArray());
        return ApiResponse::success(data:new BlogCollection($blogs),message:'Get Blog List');
    }

    public function show($id): JsonResponse
    {
        $blog = $this->blogService->find($id);
        return ApiResponse::success(data:new BlogResource($blog),message:'Get Blog by ID');
    }

    public function store(StoreApiRequest $request): JsonResponse
    {
        $blog = $this->blogService->create($request->toArray());
        return ApiResponse::success(data:new BlogResource($blog),message:'Create Blog');
    }

    /**
     * @throws Exception
     */
    public function update(UpdateApiRequest $request, $id): JsonResponse
    {
        $blog = $this->blogService->update($request->toArray(),$id);
        return ApiResponse::success(data:new BlogResource($blog),message:'Update Blog');
    }

    /**
     * @throws Exception
     */
    public function destroy(): JsonResponse
    {
        $blog = $this->blogService->delete(request()->id);
        return ApiResponse::success(data:null,message:'Delete Blog');
    }
}
