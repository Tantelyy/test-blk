@php
    $isEdit = isset($product);
    $formAction = $isEdit ? route('products.update', $product) : route('products.store');
@endphp

<form method="POST" action="{{ $formAction }}">
    @csrf
    @if($isEdit)
        @method('PUT')
    @endif

    <div class="grid gap-6">
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700">{{ __('Nom') }}</label>
            <input id="name" name="name" type="text" value="{{ old('name', $product->name ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required />
            @error('name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="price" class="block text-sm font-medium text-gray-700">{{ __('Prix') }}</label>
            <input id="price" name="price" type="text" value="{{ old('price', $product->price ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required />
            @error('price')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="pt-4">
            <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition">
                {{ $submitLabel }}
            </button>
            <a href="{{ route('products.index') }}" class="ml-3 text-sm text-gray-600 hover:text-gray-900">{{ __('Retour à la liste') }}</a>
        </div>
    </div>
</form>
