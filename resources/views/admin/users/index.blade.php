<x-main>
    <h1 class="pt-16 pb-10 text-4xl font-semibold text-center">Users</h1>
    <div class="mb-5 ml-5">
        <a href="{{ route('users.create') }}" 
           class="p-2  text-sm bg-white border border-gray-300 rounded-lg hover:bg-gray-100">
           + Add User
        </a>
    </div>
      

    <!-- Grid untuk card -->
    <div class="grid gap-6 sm:grid-cols-1 md:grid-cols-2 xl:grid-cols-3 px-5">
        @foreach ($users as $user)
            <div class="p-5 bg-white border border-gray-200 rounded-lg shadow-md">
                <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900">{{ $user->name }}</h5>
                <p class="mb-3 text-gray-700">{{ $user->email }}</p>

                <div class="flex items-center space-x-4">
                    <a href="{{ route('users.edit', $user->id) }}" class="text-blue-600 hover:text-blue-800">Edit</a>
                    <form method="POST" action="{{ route('users.destroy', $user->id) }}" onsubmit="return confirm('Yakin hapus?')">
                        @csrf
                        @method("DELETE")
                        <button type="submit" class="text-red-600 hover:text-red-800">Delete</button>
                    </form>
                </div>

                <p class="mt-4 px-4 py-1 text-sm text-center rounded-md bg-slate-200 text-slate-500">
                    {{ $user->posts_count ?? 0 }} Posts
                </p>
            </div>
        @endforeach
    </div>
</x-main>
