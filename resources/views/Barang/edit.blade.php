<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Data Barang') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('barang.update', $barang->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Nama Barang</label>
                        <input type="text" name="nama_barang" value="{{ $barang->nama_barang }}" class="border rounded w-full py-2 px-3 focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Jumlah</label>
                        <input type="number" name="jumlah" value="{{ $barang->jumlah }}" class="border rounded w-full py-2 px-3 focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Deskripsi</label>
                        <textarea name="deskripsi" class="border rounded w-full py-2 px-3 focus:ring-2 focus:ring-blue-500">{{ $barang->deskripsi }}</textarea>
                    </div>
                    <div class="flex items-center space-x-4">
                        <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-6 rounded">Update</button>
                        <a href="{{ route('barang.index') }}" class="text-gray-600">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>