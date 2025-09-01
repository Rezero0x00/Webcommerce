
<x-main>
    
<div class="min-h-screen py-10">
    <div class="max-w-3xl mx-auto bg-white p-8 rounded-2xl shadow-lg">
        <h1 class="text-3xl font-bold text-blue-700 mb-8 text-center">Update Data category</h1>
        
        <form action="{{ route('categories.update', $category->id) }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @csrf
            @method('PUT')

            <!-- Nama -->
            <div class="col-span-1">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama</label>
                <input type="text" name="name" id="name" 
                       class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none"
                       placeholder="Masukkan nama lengkap" required value="{{ old('name', $category->name) }}">
            </div>

            <!-- slug -->
            <div class="col-span-1">
                <label for="slug" class="block text-sm font-medium text-gray-700 mb-2">slug</label>
                <input type="text" name="slug" id="slug" 
                       class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none"
                       placeholder="Masukkan slug" required value="{{ old('name', $category->slug) }}">
            </div>

            <div class="col-span-1 md:col-span-2 flex justify-end">
                <button type="submit" 
                        class="px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition duration-200">
                    Simpan Data
                </button>
            </div>
        </form>
    </div>
</div>
</x-main>