<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreInventoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'incomingQuantity' => ['required', 'numeric', 'min:0.01'],
            'purchasePrice' => ['required', 'numeric', 'min:0'],
            'salePrice' => ['required', 'numeric', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'incomingQuantity.required' => 'La quantité en entrée est obligatoire.',
            'incomingQuantity.numeric' => 'La quantité en entrée doit être un nombre.',
            'incomingQuantity.min' => 'La quantité en entrée doit être supérieure à 0.',
            'purchasePrice.required' => 'Le prix d’achat est obligatoire.',
            'purchasePrice.numeric' => 'Le prix d’achat doit être un montant valide.',
            'purchasePrice.min' => 'Le prix d’achat doit être supérieur ou égal à 0.',
            'salePrice.required' => 'Le prix de vente est obligatoire.',
            'salePrice.numeric' => 'Le prix de vente doit être un montant valide.',
            'salePrice.min' => 'Le prix de vente doit être supérieur ou égal à 0.',
        ];
    }
}
