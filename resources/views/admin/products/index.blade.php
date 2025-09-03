<x-main>
    <h1 class="pt-16 pb-10 text-4xl font-semibold text-center">Products</h1>
    <div class="mb-5 ml-5">
        <a href="{{ route('products.create') }}" 
           class="p-2  text-sm bg-white border border-gray-300 rounded-lg hover:bg-gray-100">
           + Add product
        </a>
    </div>
      

    <!-- Grid untuk card -->
    <div class="grid gap-6 sm:grid-cols-1 md:grid-cols-2 xl:grid-cols-3 px-5">
        @foreach ($products as $product)
            <div class="p-5 bg-white border border-gray-200 rounded-lg shadow-md">
                <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900">{{ $product->name }}</h5>
                <p class="mb-3 text-gray-700">{{ $product->slug }}</p>
                <p class="mb-3 text-gray-700">{{ $product->description }}</p>
                @if ($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" class="w-[50%] h-[50%] mb-5" alt="" srcset="">
                @else
                    <img src="{{ asset('images/notfound.png') }}" class="w-[50%] h-[50%] mb-5" alt="" srcset="">
                @endif
                <div class="flex items-center space-x-4">
                    <a href="{{ route('products.edit', $product->id) }}" class="text-blue-600 hover:text-blue-800">Edit</a>
                    <form method="POST" action="{{ route('products.destroy', $product->id) }}" onsubmit="return confirm('Yakin hapus?')">
                        @csrf
                        @method("DELETE")
                        <button type="submit" class="text-red-600 hover:text-red-800">Delete</button>
                    </form>
                </div>
{{-- 
                <p class="mt-4 px-4 py-1 text-sm text-center rounded-md bg-slate-200 text-slate-500">
                    {{ $product->posts_count ?? 0 }} Posts
                </p> --}}
            </div>
        @endforeach
    </div>
</x-main>
