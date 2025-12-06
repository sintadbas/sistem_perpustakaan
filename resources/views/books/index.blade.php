<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Daftar Buku Perpustakaan</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-4 mb-4 rounded">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="bg-red-100 text-red-700 p-4 mb-4 rounded">{{ session('error') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($books as $book)
                        <div class="border border-gray-200 p-4 rounded-lg shadow-sm hover:shadow-md transition">
                            <span class="bg-indigo-100 text-indigo-800 text-xs font-semibold px-2 py-1 rounded">
                                {{ $book->category->name }}
                            </span>
                            
                            <h3 class="font-bold text-lg mt-2">{{ $book->title }}</h3>
                            <p class="text-gray-600 text-sm">Penulis: {{ $book->author }}</p>
                            <p class="text-sm font-medium mt-2 {{ $book->stock > 0 ? 'text-green-600' : 'text-red-600' }}">
                                Stok: {{ $book->stock }}
                            </p>
                            
                            <form action="{{ route('loan.store', $book->id) }}" method="POST" class="mt-4">
                                @csrf
                                <button type="submit" 
                                    class="w-full text-white px-4 py-2 rounded text-sm transition
                                    {{ $book->stock < 1 ? 'bg-gray-400 cursor-not-allowed' : 'bg-blue-600 hover:bg-blue-700' }}"
                                    {{ $book->stock < 1 ? 'disabled' : '' }}>
                                    {{ $book->stock < 1 ? 'Stok Habis' : 'Pinjam Sekarang' }}
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
