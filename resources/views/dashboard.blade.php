<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid gap-6 lg:grid-cols-3">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <p class="text-sm font-medium text-gray-500">{{ __('Valeur totale du stock') }}</p>
                        <p class="mt-4 text-3xl font-semibold text-gray-900">{{ number_format($totalStockValue, 2, ',', ' ') }} Ar</p>
                        <p class="mt-2 text-sm text-gray-500">{{ __('Somme des prix d’achat pour les produits en stock') }}</p>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <p class="text-sm font-medium text-gray-500">{{ __('Nombre total de clients') }}</p>
                        <p class="mt-4 text-3xl font-semibold text-gray-900">{{ $totalCustomers }}</p>
                        <p class="mt-2 text-sm text-gray-500">{{ __('Nombre de clients enregistrés') }}</p>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <p class="text-sm font-medium text-gray-500">{{ __('Nombre total de produits') }}</p>
                        <p class="mt-4 text-3xl font-semibold text-gray-900">{{ number_format($totalProductsQuantity, 2, ',', ' ') }}</p>
                        <p class="mt-2 text-sm text-gray-500">{{ __('Quantité totale des produits disponibles en stock') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
