<?php
namespace App\Services;

use App\Repositories\CustomerRepository;
use App\Services\Repo\InterfaceRepo;
use Exception;
use Illuminate\Pagination\LengthAwarePaginator;

readonly class CustomerService implements InterfaceRepo
{
    public function __construct(private CustomerRepository $customerRepository)
    {
    }

    public function getAll(array $filter=[]): LengthAwarePaginator
    {
      return $this->customerRepository->getAllCustomer($filter);
    }

    public function create($data)
    {
        return $this->customerRepository->createCustomer($data);
    }

    /**
     * @throws Exception
     */
    public function update(array $data, $id)
    {
        return $this->customerRepository->updateCustomer($data,$id);
    }

    /**
     * @throws Exception
     */
    public function destroy($id): true
    {
        return $this->customerRepository->destroyCustomer($id);
    }

    public function find($id)
    {
        return $this->customerRepository->getCustomerById($id);
    }

    /**
     * @throws Exception
     */
    public function delete($id): true
    {
        return $this->customerRepository->deleteCustomer($id);
    }

    /**
     * @throws Exception
     */
    public function restore($id): true
    {
        return $this->customerRepository->restoreCustomer($id);
    }
}
