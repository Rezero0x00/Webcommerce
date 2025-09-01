<x-main>
    <h1 class="pt-16 pb-10 text-4xl font-semibold text-center">Categories</h1>
    <div class="mb-5 ml-5">
        <a href="{{ route('categories.create') }}" 
           class="p-2  text-sm bg-white border border-gray-300 rounded-lg hover:bg-gray-100">
           + Add category
        </a>
    </div>
      

    <!-- Grid untuk card -->
    <div class="grid gap-6 sm:grid-cols-1 md:grid-cols-2 xl:grid-cols-3 px-5">
        @foreach ($categories as $category)
            <div class="p-5 bg-white border border-gray-200 rounded-lg shadow-md">
                <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900">{{ $category->name }}</h5>
                <p class="mb-3 text-gray-700">{{ $category->email }}</p>

                <div class="flex items-center space-x-4">
                    <a href="{{ route('categories.edit', $category->id) }}" class="text-blue-600 hover:text-blue-800">Edit</a>
                    <form method="POST" action="{{ route('categories.destroy', $category->id) }}" onsubmit="return confirm('Yakin hapus?')">
                        @csrf
                        @method("DELETE")
                        <button type="submit" class="text-red-600 hover:text-red-800">Delete</button>
                    </form>
                </div>

                <p class="mt-4 px-4 py-1 text-sm text-center rounded-md bg-slate-200 text-slate-500">
                    {{ $category->posts_count ?? 0 }} Posts
                </p>
            </div>
        @endforeach
    </div>
</x-main>
