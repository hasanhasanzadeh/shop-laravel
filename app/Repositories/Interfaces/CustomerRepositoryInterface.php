<?php

namespace App\Repositories\Interfaces;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface CustomerRepositoryInterface
{
    public function getAllCustomer(array $filter = []): LengthAwarePaginator;

    public function createCustomer(array $data): User;

    public function updateCustomer(array $data, int $id): User;

    public function destroyCustomer(int $id): bool;

    public function deleteCustomer(int $id): bool;

    public function restoreCustomer(int $id): bool;

    public function getCustomerById(int $id): User;

    public function getCustomerByEmail(string $email): User;

    public function getCustomerByPhone(string $phone): User;
}
