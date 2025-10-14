<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daftar Genre</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 text-gray-800">

    <div class="max-w-3xl mx-auto my-12 bg-white shadow-lg rounded-2xl overflow-hidden">
        <div class="bg-blue-600 text-white py-4 text-center text-2xl font-semibold">
            Daftar Genre Buku
        </div>

        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-blue-100 text-blue-800 uppercase text-sm">
                    <th class="py-3 border-b border-gray-300">NO</th>
                    <th class="py-3 border-b border-gray-300">Nama Genre</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($genres as $genre)
                    <tr class="hover:bg-blue-50 transition">
                        <td class="text-center py-2 border-b border-gray-200">{{ $genre['id'] }}</td>
                        <td class="text-center py-2 border-b border-gray-200">{{ $genre['name'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="p-4 text-center">
            <a href="/author" class="inline-block text-blue-600 font-medium hover:underline">
                Lihat Daftar Author →
            </a>
        </div>
    </div>

</body>
</html>
