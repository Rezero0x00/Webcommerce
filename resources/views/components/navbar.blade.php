<nav class="bg-[#a4a8b0] text-white shadow-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Logo -->
            <div class="flex-shrink-0 flex items-center">
                <a href="{{ route('home') }}" class="text-2xl font-bold text-[#585858]">MyApp</a>
            </div>

            <!-- Menu -->
            <div class="hidden md:flex space-x-6 items-center">
                @admin
                    <a href="/admin">admin</a>
                    <a href="/admin/users">users</a>
                    <a href="/admin/products">product</a>
                    <a href="/admin/categories">category</a>
                @endadmin
            </div>

            <!-- Auth -->
            <div class="flex items-center space-x-4">
                @auth
                    <span class="text-sm">Hi, {{ Auth::user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 hover:text-red-500 text-sm">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 rounded-lg text-sm">Login</a>
                    <a href="{{ route('register') }}" class="px-4 py-2 bg-green-600 hover:bg-green-700 rounded-lg text-sm">Register</a>
                @endauth
            </div>
        </div>
    </div>
</nav>
