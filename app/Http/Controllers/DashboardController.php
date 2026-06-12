<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(protected DashboardService $service)
    {
        // $this->middleware(['auth', 'verified']);
    }

    public function index(): View
    {
        return view('dashboard', [
            'totalCustomers' => $this->service->totalCustomers(),
            'totalProductsQuantity' => $this->service->totalProductsQuantity(),
            'totalStockValue' => $this->service->totalStockValue(),
        ]);
    }
}
