<?php

namespace App\Services;

use App\Models\Inventory;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class InventoryService
{
    public function addStock(Product $product, array $data): Inventory
    {
        return DB::transaction(function () use ($product, $data) {
            $inventory = Inventory::create([
                'productID' => $product->id,
                'salePrice' => $data['salePrice'],
                'purchasePrice' => $data['purchasePrice'],
                'incomingQuantity' => $data['incomingQuantity'],
            ]);

            if (bccomp((string) $product->price, (string) $data['salePrice'], 2) !== 0) {
                $product->update(['price' => $data['salePrice']]);
            }

            return $inventory;
        });
    }
}
