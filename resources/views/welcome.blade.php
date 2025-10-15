<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Modern</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">

    <section class="relative h-[90vh] flex items-center justify-center">
        <img src="https://picsum.photos/1600/900?grayscale&blur=1" 
             alt="Library Background" 
             class="absolute inset-0 w-full h-full object-cover brightness-75">

        <div class="relative z-10 text-center text-white px-6">
            <h1 class="text-5xl font-extrabold mb-4 drop-shadow-lg">Selamat Datang di <span class="text-emerald-400">Perpustakaan Modern</span></h1>
            <p class="text-lg mb-8 text-gray-200 max-w-2xl mx-auto">
                Jelajahi ribuan buku menarik, kenali para penulis hebat, dan temukan genre favoritmu!
            </p>

            <div class="flex flex-wrap justify-center gap-4">
                <a href="{{ route('books.index') }}" class="bg-emerald-500 hover:bg-emerald-600 text-white px-6 py-3 rounded-full shadow-lg transition font-semibold">
                    Lihat Buku
                </a>
                <a href="{{ route('genre.index') }}" class="bg-indigo-500 hover:bg-indigo-600 text-white px-6 py-3 rounded-full shadow-lg transition font-semibold">
                    Genre Buku
                </a>
                <a href="{{ route('author.index') }}" class="bg-amber-500 hover:bg-amber-600 text-white px-6 py-3 rounded-full shadow-lg transition font-semibold">
                    Penulis
                </a>
            </div>
        </div>
    </section>

    <section class="bg-white py-16 text-center">
        <h2 class="text-3xl font-bold text-gray-800 mb-6">Kenapa Memilih Kami?</h2>
        <p class="text-gray-600 max-w-3xl mx-auto mb-10">
            Kami hadir untuk membantu kamu menemukan inspirasi lewat literasi. Akses cepat, tampilan modern, dan pengalaman membaca yang seru!
        </p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 px-8 max-w-6xl mx-auto">
            <div class="p-6 bg-gray-50 rounded-2xl shadow hover:shadow-md transition">
                <img src="https://picsum.photos/seed/reading/200" class="w-20 h-20 mx-auto rounded-full mb-4" alt="Reading">
                <h3 class="font-semibold text-lg text-emerald-600">Buku Berkualitas</h3>
                <p class="text-gray-600 text-sm mt-2">Temukan koleksi buku pilihan dari berbagai kategori.</p>
            </div>
            <div class="p-6 bg-gray-50 rounded-2xl shadow hover:shadow-md transition">
                <img src="https://picsum.photos/seed/author/200" class="w-20 h-20 mx-auto rounded-full mb-4" alt="Author">
                <h3 class="font-semibold text-lg text-indigo-600">Penulis Inspiratif</h3>
                <p class="text-gray-600 text-sm mt-2">Kenali lebih dekat para penulis favoritmu.</p>
            </div>
            <div class="p-6 bg-gray-50 rounded-2xl shadow hover:shadow-md transition">
                <img src="https://picsum.photos/seed/library/200" class="w-20 h-20 mx-auto rounded-full mb-4" alt="Library">
                <h3 class="font-semibold text-lg text-amber-600">Akses Mudah</h3>
                <p class="text-gray-600 text-sm mt-2">Nikmati tampilan modern yang ramah pengguna dan cepat.</p>
            </div>
        </div>
    </section>

    <footer class="bg-gray-900 text-gray-400 text-center py-4 text-sm">
        © {{ date('Y') }} Perpustakaan Modern. Dibuat dengan ❤️ oleh Tegar Asayahanda Firdaus.
    </footer>
</body>
</html>
