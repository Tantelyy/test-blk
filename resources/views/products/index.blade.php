<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Gestion des produits') }}
            </h2>
            <a href="{{ route('products.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition">
                {{ __('Nouveau produit') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="rounded-lg bg-green-50 border border-green-200 p-4 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-4">
                <form method="GET" action="{{ route('products.index') }}" class="flex flex-col sm:flex-row sm:items-center gap-3">
                    <label for="search" class="sr-only">{{ __('Rechercher un produit') }}</label>
                    <input id="search" name="search" type="text" value="{{ $search }}" placeholder="{{ __('Rechercher un produit par nom') }}" class="min-w-0 flex-1 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-semibold hover:bg-indigo-500">{{ __('Rechercher') }}</button>
                </form>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if($products->isEmpty())
                        <p class="text-sm text-gray-600">{{ __('Aucun produit trouvé. Commencez par en créer un.') }}</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Nom') }}</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Prix') }}</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Quantité disponible') }}</th>
                                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($products as $product)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $product->name }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ number_format($product->price, 2, ',', ' ') }} Ar</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                <span class="inline-flex items-center rounded-full bg-green-100 px-3 py-1 text-sm font-medium text-green-800">
                                                    {{ number_format($product->inventories_sum_incomingquantity ?? 0, 2, ',', ' ') }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium flex gap-2 justify-end">
                                                <div x-data="{ open: {{ old('inventory_product_id') == $product->id ? 'true' : 'false' }} }" x-cloak>
                                                    <button type="button" @click="open = true" class="text-green-600 hover:text-green-900">{{ __('Entrer en stock') }}</button>

                                                    <div x-show="open" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4" style="display: none;">
                                                        <div @click.away="open = false" class="w-full max-w-2xl bg-white rounded-xl shadow-xl overflow-hidden">
                                                            <div class="p-6">
                                                                <div class="flex items-start justify-between gap-4">
                                                                    <div>
                                                                        <h3 class="text-lg font-semibold text-gray-900">{{ __('Entrée en stock') }}</h3>
                                                                        <p class="text-sm text-gray-600">{{ __('Produit :') }} {{ $product->name }}</p>
                                                                    </div>
                                                                    <button type="button" @click="open = false" class="text-gray-400 hover:text-gray-700">×</button>
                                                                </div>

                                                                <form method="POST" action="{{ route('products.inventory.store', $product) }}" class="mt-6 space-y-4">
                                                                    @csrf
                                                                    <input type="hidden" name="inventory_product_id" value="{{ $product->id }}">

                                                                    <div>
                                                                        <label for="incomingQuantity-{{ $product->id }}" class="block text-sm font-medium text-gray-700">{{ __('Quantité arrivée') }}</label>
                                                                        <input id="incomingQuantity-{{ $product->id }}" name="incomingQuantity" type="text" value="{{ old('incomingQuantity') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required />
                                                                        @if($errors->has('incomingQuantity') && old('inventory_product_id') == $product->id)
                                                                            <p class="mt-1 text-sm text-red-600">{{ $errors->first('incomingQuantity') }}</p>
                                                                        @endif
                                                                    </div>

                                                                    <div>
                                                                        <label for="purchasePrice-{{ $product->id }}" class="block text-sm font-medium text-gray-700">{{ __('Prix d’achat') }}</label>
                                                                        <input id="purchasePrice-{{ $product->id }}" name="purchasePrice" type="text" value="{{ old('purchasePrice') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required />
                                                                        @if($errors->has('purchasePrice') && old('inventory_product_id') == $product->id)
                                                                            <p class="mt-1 text-sm text-red-600">{{ $errors->first('purchasePrice') }}</p>
                                                                        @endif
                                                                    </div>

                                                                    <div>
                                                                        <label for="salePrice-{{ $product->id }}" class="block text-sm font-medium text-gray-700">{{ __('Prix de vente') }}</label>
                                                                        <input id="salePrice-{{ $product->id }}" name="salePrice" type="text" value="{{ old('salePrice', $product->price) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required />
                                                                        @if($errors->has('salePrice') && old('inventory_product_id') == $product->id)
                                                                            <p class="mt-1 text-sm text-red-600">{{ $errors->first('salePrice') }}</p>
                                                                        @endif
                                                                    </div>

                                                                    <div class="flex items-center justify-end gap-3 pt-4">
                                                                        <button type="button" @click="open = false" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">{{ __('Annuler') }}</button>
                                                                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-medium hover:bg-indigo-500">{{ __('Enregistrer') }}</button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <a href="{{ route('products.edit', $product) }}" class="text-indigo-600 hover:text-indigo-900">{{ __('Modifier') }}</a>
                                                <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('{{ __('Voulez-vous vraiment supprimer ce produit ?') }}');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900">{{ __('Supprimer') }}</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-6">
                            {{ $products->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
