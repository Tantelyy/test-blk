<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Inventory;

class DashboardService
{
    public function totalCustomers(): int
    {
        return Customer::count();
    }

    public function totalProductsQuantity(): float
    {
        return (float) Inventory::where('incomingQuantity', '>', 0)->sum('incomingQuantity');
    }

    public function totalStockValue(): float
    {
        return (float) Inventory::where('incomingQuantity', '>', 0)
            ->selectRaw('SUM(purchasePrice * incomingQuantity) as total')
            ->value('total') ?: 0;
    }
}
