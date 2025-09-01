<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @vite('resources/css/app.css')
    
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
  <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8">
    <h1 class="text-2xl font-bold text-center mb-6 text-gray-800">Daftar Akun</h1>

    <!-- Form Registrasi -->
    <form action="/register" method="POST" class="space-y-4">
      @csrf
      <!-- Nama -->
      <div>
        <label class="block text-gray-700 mb-1">Nama Lengkap</label>
        <input type="text" name="name" placeholder="Nama Lengkap"
          class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
      </div>

      <!-- Email -->
      <div>
        <label class="block text-gray-700 mb-1">Email</label>
        <input type="email" name="email" placeholder="nama@kampus.ac.id"
          class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
      </div>

      <!-- Password -->
      <div>
        <label class="block text-gray-700 mb-1">Password</label>
        <input type="password" name="password" 
          class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
      </div>

      <!-- Tombol Submit -->
      <button type="submit"
        class="w-full bg-green-600 text-white py-2 rounded-lg hover:bg-green-700 transition">
        Daftar
      </button>
    </form>

    <!-- Link ke Login -->
    <p class="text-center text-sm text-gray-600 mt-4">
      Sudah punya akun?
      <a href="/login" class="text-blue-600 hover:underline">Login di sini</a>
    </p>
  </div>

</body>
</html>