<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<script>
    function showConfirmDelete(id) {
        let form = document.getElementById('deleteForm');
        form.action = '/cireng/' + id; // route ke destroy
        document.getElementById('confirmModal').classList.remove('hidden');
    }

    function closeConfirm() {
        document.getElementById('confirmModal').classList.add('hidden');
    }
</script>


<body>
    <div class="flex h-screen">
        @include('includes.sidebar')
        <div class='w-4/5'>
            <div class="px-7 py-4">
                <div class="bg-gray-300 rounded-lg flex justify-between items-center px-6 py-4">
                    <h3 class='text-xl font-medium'>Data Produk</h3>
                    <div class="flex gap-3">
                        <a href="/cireng/create" class="bg-[#1AA4BC] hover:bg-[#178FA3] text-white px-4 py-2 rounded-md transition duration-200">
                            <i class="fa-solid fa-plus"></i>
                            Tambah Produk
                        </a>
                        <button class="bg-red-700 hover:bg-red-800 text-white px-4 py-2 rounded-md transition duration-200">
                            <span>Logout</span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="px-7 py-4">
                <div class="w-full border rounded-lg">
                    <div class="flex justify-between">
                        <h3 class='text-3xl px-4 py-4 font-medium text-[#1AA4BC]'>Data Cireng</h3>
                        <div class="px-4 py-4">
                            <input type="text" name="search" placeholder='search' class="border border-gray-500 rounded-lg px-5 py-2"></input>
                        </div>
                    </div>

                    <div class="px-4 py-2 shadow-lg rounded-lg overflow-hidden">
                        <table class='min-w-full border border-gray-300 text-sm'>
                            <thead class='bg-gray-100'>
                                <tr>
                                    <th class='border px-4 py-2 text-left'>No</th>
                                    <th class='border px-4 py-2 text-left'>Gambar</th>
                                    <th class='border px-4 py-2 text-left'>Harga</th>
                                    <th class='border px-4 py-2 text-left'>Rasa</th>
                                    <th class='border px-4 py-2 text-center w-32'>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($cireng as $key => $item)
                                <tr>
                                    <td class='border px-4 py-2 text-left'>{{ $key+1 }}</td>
                                    <td class='border px-4 py-2 text-left'>{{ $item->gambar }}</td>
                                    <td class='border px-4 py-2 text-left'>{{ $item->harga }}</td>
                                    <td class='border px-4 py-2 text-left'>{{ $item->rasa }}</td>
                                    <td class='border px-4 py-2 text-center'>
                                        <div class="flex justify-center items-center gap-3">
                                            <a href="{{ route('cireng.edit', $item->id_cireng) }}" class="bg-orange-500 text-white px-3 py-2 rounded-md hover:bg-orange-600">
                                                <i class="fa-solid fa-pen"></i>
                                            </a>
                                            <button type="button"
                                                onclick="showConfirmDelete('{{ $item->id_cireng }}')"
                                                class="bg-red-500 text-white px-3 py-2 rounded-md hover:bg-red-600">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-3">Tidak ada data cireng</td>
                                </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>
                </div>
            </div>
            <!-- Modal Konfirmasi Hapus -->
            <div id="confirmModal"
                class="hidden fixed inset-0 bg-white/30 backdrop-blur-sm flex justify-center items-center z-50">
                <div class="bg-white p-6 rounded-lg shadow-lg text-center max-w-sm w-full">
                    <h2 class="text-lg font-semibold mb-4">Konfirmasi Hapus</h2>
                    <p class="mb-6">Yakin ingin menghapus data ini?</p>
                    <div class="flex justify-center gap-4">
                        <button onclick="closeConfirm()"
                            class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Batal</button>

                        <form id="deleteForm" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>