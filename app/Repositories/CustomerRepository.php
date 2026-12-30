<?php

namespace App\Repositories;

use App\Models\User;
use App\Repositories\Interfaces\CustomerRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class CustomerRepository implements CustomerRepositoryInterface
{
    /**
     * Get all customers with filtering and pagination.
     */
    public function getAllCustomer(array $filter = []): LengthAwarePaginator
    {
        $allowedPerPage = [10, 25, 50, 100, 200, 500];
        $allowedSorts = ['id', 'created_at', 'updated_at'];

        $perPage = (int) ($filter['per_page'] ?? 10);
        $perPage = in_array($perPage, $allowedPerPage, true) ? $perPage : 10;

        $sort = $filter['sort'] ?? 'created_at';
        $sort = in_array($sort, $allowedSorts, true) ? $sort : 'created_at';

        $direction = strtolower($filter['direction'] ?? 'desc');
        $direction = in_array($direction, ['asc', 'desc'], true) ? $direction : 'desc';

        $query = User::query();

        // Search
        $query->when(!empty($filter['search']), function ($query) use ($filter) {
            $keyword = trim($filter['search']);

            $query->where(function ($query) use ($keyword) {
                $query->where('last_name', 'LIKE', "%{$keyword}%")
                    ->orWhere('email', 'LIKE', "%{$keyword}%")
                    ->orWhere('mobile', 'LIKE', "%{$keyword}%");
            });
        });

        // Filters
        foreach (['is_admin', 'is_active', 'gender'] as $field) {
            if (array_key_exists($field, $filter) && $filter[$field] !== null && $filter[$field] !== '') {
                $query->where($field, $filter[$field]);
            }
        }

        return $query
            ->orderBy($sort, $direction)
            ->paginate($perPage)
            ->appends($filter);
    }

    /**
     * Create a new customer.
     * @throws \Throwable
     */
    public function createCustomer(array $data): User
    {
        $data = $this->normalizeCustomerData($data);
        return User::query()->create($data);
    }

    /**
     * Update an existing customer.
     */
    public function updateCustomer(array $data, int $id): User
    {
        $data = $this->normalizeCustomerData($data);
        return DB::transaction(static function () use ($data, $id): User {
            $user = User::query()
                ->lockForUpdate()
                ->findOrFail($id);

            $user->update($data);

            return $user->refresh();
        });
    }

    /**
     * Soft delete a customer.
     */
    public function destroyCustomer(int $id): bool
    {
        return DB::transaction(static function () use ($id): bool {
            $user = User::query()
                ->lockForUpdate()
                ->findOrFail($id);

            return (bool) $user->delete();
        });
    }

    /**
     * Permanently delete a customer.
     */
    public function deleteCustomer(int $id): bool
    {
        return DB::transaction(static function () use ($id): bool {
            $user = User::query()
                ->withTrashed()
                ->lockForUpdate()
                ->findOrFail($id);

            return (bool) $user->forceDelete();
        });
    }

    /**
     * Restore a soft-deleted customer.
     */
    public function restoreCustomer(int $id): bool
    {
        return DB::transaction(static function () use ($id): bool {
            $user = User::onlyTrashed()
                ->lockForUpdate()
                ->findOrFail($id);

            return (bool) $user->restore();
        });
    }

    /**
     * Get customer by ID.
     */
    public function getCustomerById(int $id): User
    {
        return User::query()->findOrFail($id);
    }

    /**
     * Get customer by email.
     */
    public function getCustomerByEmail(string $email): User
    {
        return User::query()
            ->where('email', $email)
            ->firstOrFail();
    }

    /**
     * Get customer by phone number.
     */
    public function getCustomerByPhone(string $phone): User
    {
        return User::query()
            ->where('mobile', $phone)
            ->firstOrFail();
    }

    /**
     * Normalize customer boolean and integer fields.
     */
    private function normalizeCustomerData(array $data): array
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
}
