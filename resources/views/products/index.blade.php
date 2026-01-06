<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Products') }}
            </h2>

            @if(auth()->user()->role === 'admin')
                <a href="{{ route('products.create') }}"
                   class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                    + Tambah Produk
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @forelse($products as $p)
                        <div class="border-b py-4 flex items-start justify-between">
                            <div>
                                <a class="text-lg font-semibold text-indigo-700 hover:underline"
                                   href="{{ route('products.show', $p->id) }}">
                                    {{ $p->name }}
                                </a>
                                <div class="text-sm text-gray-600 mt-1">
                                    SKU: {{ $p->sku }} • Stock: {{ $p->stock }} • Price: {{ $p->price }}
                                </div>
                            </div>

                            @if(auth()->user()->role === 'admin')
                                <div class="flex gap-2">
                                    <a href="{{ route('products.edit', $p->id) }}"
                                       class="px-3 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600">
                                        Edit
                                    </a>

                                    <form method="POST" action="{{ route('products.destroy', $p->id) }}"
                                          onsubmit="return confirm('Yakin hapus produk ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    @empty
                        <p class="text-gray-600">Belum ada data produk.</p>
                    @endforelse

                    <div class="mt-4">
                        {{ $products->links() }}
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
