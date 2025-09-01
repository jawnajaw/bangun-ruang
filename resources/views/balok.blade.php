<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator Balok</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-r from-blue-100 to-blue-200 min-h-screen flex items-center justify-center">

    <div class="bg-white shadow-xl rounded-2xl p-8 w-full max-w-md">
        <h1 class="text-2xl font-bold text-center text-blue-600 mb-6">📐 Hitung Balok</h1>

        <form action="{{ route('store_balok') }}" method="post" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700">Panjang</label>
                <input type="number" name="angka1" class="mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Lebar</label>
                <input type="number" name="angka2" class="mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Tinggi</label>
                <input type="number" name="angka3" class="mt-1 w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2" required>
            </div>

            <div class="flex justify-between items-center mt-6">
                <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">Hitung</button>
                <a href="{{ url()->previous() }}" class="px-5 py-2 bg-gray-200 text-gray-700 rounded-lg shadow hover:bg-gray-300 transition">Kembali</a>
            </div>
        </form>

        <div class="mt-8 p-4 bg-blue-50 rounded-lg text-gray-800">
            <h3 class="text-lg font-semibold text-blue-700">Hasil Perhitungan:</h3>
            <p class="mt-2">📏 <span class="font-medium">Luas Permukaan:</span> {{ $luas ?? 0 }}</p>
            <p>📦 <span class="font-medium">Volume:</span> {{ $volume ?? 0 }}</p>
        </div>
    </div>

</body>

</html>