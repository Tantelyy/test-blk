<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInventoryRequest;
use App\Models\Product;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;

class InventoryController extends Controller
{
    public function __construct(protected InventoryService $service)
    {
        // $this->middleware('auth');
    }

    public function store(StoreInventoryRequest $request, Product $product): RedirectResponse
    {
        $this->service->addStock($product, $request->validated());

        return redirect()->route('products.index')->with('success', 'Entrée en stock enregistrée avec succès.');
    }
}
