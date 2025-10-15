<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Genre List</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 text-gray-900 min-h-screen flex flex-col items-center py-10">
    <div class="w-full max-w-3xl bg-white shadow-lg rounded-2xl p-6">
        <h1 class="text-3xl font-bold mb-6 text-center text-indigo-600">Daftar Genre Buku</h1>

        @if($genres->count())
            <table class="w-full border border-gray-200 rounded-lg overflow-hidden">
                <thead class="bg-indigo-500 text-white">
                    <tr>
                        <th class="py-2 px-4 text-left">No</th>
                        <th class="py-2 px-4 text-left">Nama Genre</th>
                        <th class="py-2 px-4 text-left">Deskripsi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($genres as $genre)
                        <tr class="border-b hover:bg-gray-50 transition">
                            <td class="py-2 px-4">{{ $loop->iteration }}</td>
                            <td class="py-2 px-4 font-medium">{{ $genre->name }}</td>
                            <td class="py-2 px-4 text-gray-600">{{ $genre->description ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="text-center text-gray-500">Belum ada data genre.</p>
        @endif
    </div>
</body>
</html>
