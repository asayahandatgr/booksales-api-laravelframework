<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Buku</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 min-h-screen flex flex-col items-center py-10">

    <div class="w-full max-w-6xl bg-white rounded-2xl shadow-lg p-8">
        <h1 class="text-3xl font-bold text-center mb-8 text-emerald-600">Daftar Buku</h1>

        @if ($books->count())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($books as $book)
                    <div class="bg-gray-50 border border-gray-200 rounded-xl shadow-sm hover:shadow-lg transition p-5 flex flex-col">
                        <img src="https://picsum.photos/seed/{{ $book->id }}/400/600"
                             alt="{{ $book->title }}"
                             class="w-full h-64 object-cover rounded-lg mb-4 shadow">

                        <h2 class="text-xl font-semibold text-gray-800 mb-2">{{ $book->title }}</h2>

                        <p class="text-gray-600 text-sm mb-3 line-clamp-3">
                            {{ $book->description }}
                        </p>

                        <div class="flex justify-between text-sm text-gray-700 mb-2">
                            <p><span class="font-medium text-emerald-600">Genre :</span> {{ $book->genre->name ?? '-' }}</p>
                            <p><span class="font-medium text-emerald-600">Penulis :</span> {{ $book->author->name ?? '-' }}</p>
                        </div>

                        <div class="mt-auto">
                            <div class="flex justify-between items-center">
                                <p class="text-emerald-700 font-semibold">
                                    Rp{{ number_format($book->price, 2, ',', '.') }}
                                </p>
                                <p class="text-sm text-gray-500">
                                    Stok: {{ $book->stock }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-center text-gray-500">Belum ada data buku 😢</p>
        @endif
    </div>

</body>
</html>
