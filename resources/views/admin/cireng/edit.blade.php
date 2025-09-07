<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Cireng</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>
    <div class="min-h-screen flex justify-center items-center">
        <div class="bg-white text-black rounded-md shadow-2xl w-full max-w-2xl p-8">
            <a href="/cireng"
                class="mb-4 inline-flex items-center text-[#1AA4BC] hover:text-[#178FA3] text-sm font-semibold">
                <i class="fa-solid fa-arrow-left mr-2"></i>
                Kembali
            </a>
            <h2 class="text-2xl font-bold mb-1">EDIT DATA CIRENG</h2>
            <p class="mb-6 text-sm text-gray-600">Ubah data yang perlu diperbaiki!</p>

            <form action="{{ route('cireng.update', $cireng->id_cireng) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block font-semibold mb-1">Gambar</label>
                    <input type="file" name="gambar"
                        class="w-full border border-gray-400 px-3 py-2 rounded-md focus:outline-none focus:ring-2 focus:ring-sky-500" />
                    <p class="text-sm text-gray-600 mt-1">Gambar lama: {{ $cireng->gambar }}</p>
                </div>

                <div>
                    <label class="block font-semibold mb-1">Harga</label>
                    <input type="text" name="harga" value="{{ $cireng->harga }}"
                        class="w-full border border-gray-400 px-3 py-2 rounded-md focus:outline-none focus:ring-2 focus:ring-sky-500" />
                </div>

                <div>
                    <label class="block font-semibold mb-1">Rasa</label>
                    <select name="rasa"
                        class="w-full border border-gray-400 px-3 py-2 rounded-md focus:outline-none focus:ring-2 focus:ring-sky-500">
                        <option value="">-- Pilih Rasa --</option>
                        <option value="Ayam Suir Pedas" {{ $cireng->rasa == 'Ayam Suir Pedas' ? 'selected' : '' }}>Ayam Suir Pedas</option>
                        <option value="Ayam Suir Gurih" {{ $cireng->rasa == 'Ayam Suir Gurih' ? 'selected' : '' }}>Ayam Suir Gurih</option>
                        <option value="Bakso" {{ $cireng->rasa == 'Bakso' ? 'selected' : '' }}>Bakso</option>
                        <option value="Sosis" {{ $cireng->rasa == 'Sosis' ? 'selected' : '' }}>Sosis</option>
                    </select>
                </div>

                <button type="submit"
                    class="bg-[#1AA4BC] text-white font-semibold py-2 px-6 rounded-md hover:bg-[#178FA3] transition">
                    Update
                </button>
            </form>
        </div>
    </div>
</body>
</html>
