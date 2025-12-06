<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Riwayat Peminjaman Saya</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b bg-gray-50">
                            <th class="p-3">Buku</th>
                            <th class="p-3">Kategori</th>
                            <th class="p-3">Tgl Pinjam</th>
                            <th class="p-3">Batas Kembali</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($loans as $loan)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-3">{{ $loan->book->title }}</td>
                            <td class="p-3 text-sm text-gray-600">{{ $loan->book->category->name }}</td>
                            <td class="p-3">{{ $loan->loan_date }}</td>
                            <td class="p-3 text-red-600">{{ $loan->return_date }}</td>
                            <td class="p-3">
                                @if($loan->actual_return_date)
                                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs">Sudah Kembali</span>
                                @else
                                    <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-xs">Sedang Dipinjam</span>
                                @endif
                            </td>
                            <td class="p-3">
                                @if(!$loan->actual_return_date)
                                    <form action="{{ route('loan.return', $loan->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">
                                            Kembalikan
                                        </button>
                                    </form>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
