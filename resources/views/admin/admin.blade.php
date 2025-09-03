<x-main>
     <div class="grid gap-6 mt-20 sm:grid-cols-1 md:grid-cols-2 xl:grid-cols-3 px-5">
        @foreach ($stats as $stat)
            <div class="p-5 bg-white border border-gray-200 rounded-lg shadow-md">
                <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900">{{ $stat['name'] }}</h5>
                <p class="mb-3 text-gray-700">{{ $stat['total'] }}</p>
            </div>
        @endforeach
    </div>
</x-main>