<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daftar Author</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 text-gray-800">

    <div class="max-w-3xl mx-auto my-12 bg-white shadow-lg rounded-2xl overflow-hidden">
        <div class="bg-green-600 text-white py-4 text-center text-2xl font-semibold">
            Daftar Author Buku
        </div>

        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-green-100 text-green-800 uppercase text-sm">
                    <th class="py-3 border-b border-gray-300">NO</th>
                    <th class="py-3 border-b border-gray-300">Nama Author</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($authors as $author)
                    <tr class="hover:bg-green-50 transition">
                        <td class="text-center py-2 border-b border-gray-200">{{ $author['id'] }}</td>
                        <td class="text-center py-2 border-b border-gray-200">{{ $author['name'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="p-4 text-center">
            <a href="/genre" class="inline-block text-green-600 font-medium hover:underline">
                ← Kembali ke Daftar Genre
            </a>
        </div>
    </div>

</body>
</html>
