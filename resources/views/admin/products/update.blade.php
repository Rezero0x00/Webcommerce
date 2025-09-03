
<x-main>
    
<div class="min-h-screen py-10">
    <div class="max-w-3xl mx-auto bg-white p-8 rounded-2xl shadow-lg">
        <h1 class="text-3xl font-bold text-blue-700 mb-8 text-center">Update Data product</h1>
        
        <form action="{{ route('products.update', $product->id) }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @csrf
            @method('PUT')

            <!-- Nama -->
            <div class="col-span-1">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama</label>
                <input type="text" name="name" id="name" 
                       class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none"
                       placeholder="Masukkan nama lengkap" required value="{{ old('name', $product->name) }}">
            </div>

            <!-- slug -->
            <div class="col-span-1">
                <label for="slug" class="block text-sm font-medium text-gray-700 mb-2">slug</label>
                <input type="text" name="slug" id="slug" 
                       class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none"
                       placeholder="Masukkan slug" required value="{{ old('name', $product->slug) }}">
            </div>

            
        <!-- Harga -->
        <div class="col-span-1">
            <label for="price" class="block text-sm font-medium text-gray-700 mb-2">Harga</label>
            <input type="number" name="price" id="price" step="0.01"
                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none"
                placeholder="Masukkan harga produk" required value="{{ old('name', $product->price) }}">
        </div>

        <!-- Stok -->
        <div class="col-span-1">
            <label for="stock" class="block text-sm font-medium text-gray-700 mb-2">Stok</label>
            <input type="number" name="stock" id="stock"
                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none"
                placeholder="Masukkan jumlah stok" required value="{{ old('name', $product->stock) }}">
        </div>

        <!-- Gambar -->
        <div class="col-span-1">
            <label for="image" class="block text-sm font-medium text-gray-700 mb-2">Gambar Produk</label>
            <input type="file" name="image" id="image"
                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none"                >
        </div>

        <!-- Deskripsi -->
        <div class="col-span-1 md:col-span-2">
            <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
            <textarea name="description" id="description" rows="4"
                    class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none"
                    placeholder="Masukkan deskripsi produk" required >{{  $product->description }}</textarea>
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