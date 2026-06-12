<?php

namespace App\Services;

use App\Models\Customer;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CustomerService
{
    public function list(?string $search = null): LengthAwarePaginator
    {
        $query = Customer::orderBy('created_at', 'desc');

        if (!empty($search)) {
            $query->where(function ($query) use ($search) {
                $query->where('userName', 'like', '%' . $search . '%')
                    ->orWhere('firstName', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        return $query->paginate(15)->withQueryString();
    }

    public function create(array $data): Customer
    {
        return Customer::create($data);
    }

    public function update(Customer $customer, array $data): bool
    {
        return $customer->update($data);
    }

    public function delete(Customer $customer): bool
    {
        return $customer->delete();
    }
}
