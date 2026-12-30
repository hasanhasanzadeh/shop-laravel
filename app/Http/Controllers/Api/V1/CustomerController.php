<?php

namespace App\Http\Controllers\Api\V1;

use App\Helpers\ApiResponse;
use App\Http\ApiRequests\Customer\CreateCustomerApiRequest;
use App\Http\ApiRequests\Customer\UpdateCustomerApiRequest;
use App\Http\Controllers\Controller;
use App\Http\Resources\User\BlogCollection;
use App\Http\Resources\User\BlogResource;
use App\Services\CustomerService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function __construct(readonly private CustomerService $customerService)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $customers = $this->customerService->getAll($request->toArray());
        return ApiResponse::success(data:new BlogCollection($customers));
    }

    public function show($id): JsonResponse
    {
        $customer = $this->customerService->find($id);
        return ApiResponse::success(data: new BlogResource($customer));
    }

    public function store(CreateCustomerApiRequest $data): JsonResponse
    {
        $customer = $this->customerService->create($data->toArray());
        return ApiResponse::success(data: new BlogResource($customer));
    }

    /**
     * @throws Exception
     */
    public function update(UpdateCustomerApiRequest $data, $id): JsonResponse
    {
        $customer = $this->customerService->update($data->toArray(),$id);
        return ApiResponse::success(data: new BlogResource($customer));
    }

    /**
     * @throws Exception
     */
    public function destroy($id): JsonResponse
    {
        $result = $this->customerService->destroy($id);
        return ApiResponse::success(data: $result);
    }

    /**
     * @throws Exception
     */
    public function delete($id): JsonResponse
    {
        $result = $this->customerService->delete($id);
        return ApiResponse::success(data: $result);
    }

    /**
     * @throws Exception
     */
    public function restore($id): JsonResponse
    {
        $customer = $this->customerService->restore($id);
        return ApiResponse::success(data: new BlogResource($customer));
    }
}
