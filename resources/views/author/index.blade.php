<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Penulis</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 min-h-screen flex flex-col items-center py-10">
    <div class="w-full max-w-5xl bg-white rounded-2xl shadow-lg p-8">
        <h1 class="text-3xl font-bold text-center mb-8 text-emerald-600">Daftar Penulis Buku</h1>

        @if ($authors->count())
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                @foreach ($authors as $author)
                    <div class="bg-gray-50 border border-gray-200 rounded-xl shadow-sm hover:shadow-md transition p-5 flex flex-col items-center text-center">
                            <img src="https://picsum.photos/seed/{{ $author->id }}/400/600"
                             alt="{{ $author->name }}"
                             class="w-full h-64 object-cover rounded-lg mb-4 shadow">

                        <h2 class="text-xl font-semibold mb-2">{{ $author->name }}</h2>
                        <p class="text-gray-600 text-sm mb-3 line-clamp-3">{{ $author->bio }}</p>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-center text-gray-500">Belum ada data penulis</p>
        @endif
    </div>
</body>
</html>
