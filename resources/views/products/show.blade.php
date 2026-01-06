<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $product->name }}
            </h2>

            <a href="{{ route('products.index') }}"
               class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-2">
                <div><span class="font-semibold">SKU:</span> {{ $product->sku }}</div>
                <div><span class="font-semibold">Price:</span> {{ $product->price }}</div>
                <div><span class="font-semibold">Stock:</span> {{ $product->stock }}</div>

                @if(auth()->user()->role === 'admin')
                    <div class="pt-4 flex gap-2">
                        <a href="{{ route('products.edit', $product->id) }}"
                           class="px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600">
                            Edit
                        </a>

                        <form method="POST" action="{{ route('products.destroy', $product->id) }}"
                              onsubmit="return confirm('Yakin hapus produk ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                                Hapus
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
