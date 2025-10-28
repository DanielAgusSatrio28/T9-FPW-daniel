@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">

    {{-- 🔰 Judul & Tombol Tambah Produk --}}
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-2xl font-bold text-gray-700">Daftar Produk</h2>

        {{-- 🟩 Tombol Tambah Produk --}}
        <a href="{{ route('product-create') }}"
           class="bg-white border border-green-600 text-green-600 hover:bg-green-600 hover:text-white px-4 py-2 rounded-lg shadow flex items-center space-x-2 transition">
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="h-5 w-5 text-green-600 group-hover:text-white transition"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor"
                 stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span>Tambah Produk</span>
        </a>
    </div>

    {{-- 🔍 Form Search --}}
    <form method="GET" action="{{ route('product-index') }}" class="mb-4 flex items-center">
        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari produk..."
            class="w-1/3 rounded-lg border border-green-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500"
        >
        <button
            type="submit"
            class="ml-2 rounded-lg bg-green-600 px-4 py-2 text-black shadow-lg hover:bg-green-700 transition flex items-center space-x-2"
        >
            {{-- Ikon kaca pembesar hijau --}}
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="h-5 w-5 text-black"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor"
                 stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M21 21l-4.35-4.35M11 18a7 7 0 100-14 7 7 0 000 14z" />
            </svg>
            <span>Cari</span>
        </button>
    </form>

    {{-- 🧾 Tabel Produk --}}
    <table class="w-full border-collapse border border-gray-300">
        <thead class="bg-gray-100">
            <tr>
                <th class="border px-3 py-2">No</th>

                @php
                    function nextDirection($direction) {
                        return $direction === 'asc' ? 'desc' : 'asc';
                    }
                @endphp

                @foreach (['unit', 'type', 'information', 'qty', 'producer'] as $column)
                    <th class="border px-3 py-2">
                        <a href="{{ route('product-index', array_merge(
                            request()->except('page'),
                            ['sort' => $column, 'direction' => ($sort === $column ? nextDirection($direction) : 'asc')]
                        )) }}">
                            {{ ucfirst($column) }}
                            @if ($sort === $column)
                                {!! $direction === 'asc' ? '&uarr;' : '&darr;' !!}
                            @endif
                        </a>
                    </th>
                @endforeach

                <th class="border px-3 py-2">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($products as $product)
                <tr class="hover:bg-gray-50">
                    <td class="border px-3 py-2 text-center">
                        {{ $loop->iteration + ($products->currentPage() - 1) * $products->perPage() }}
                    </td>
                    <td class="border px-3 py-2">{{ $product->unit }}</td>
                    <td class="border px-3 py-2">{{ $product->type }}</td>
                    <td class="border px-3 py-2">{{ $product->information }}</td>
                    <td class="border px-3 py-2 text-center">{{ $product->qty }}</td>
                    <td class="border px-3 py-2">{{ $product->producer }}</td>

                    <td class="border px-3 py-2 text-center flex items-center justify-center space-x-3">

                        {{-- 👁️ Detail --}}
                        <a href="{{ route('product-show', $product->id) }}"
                           class="flex items-center text-blue-600 hover:text-blue-800 transition">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-5 w-5 mr-1"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            Detail
                        </a>

                        {{-- ✏️ Edit --}}
                        <a href="{{ route('product-edit', $product->id) }}"
                           class="flex items-center text-yellow-600 hover:text-yellow-700 transition">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-5 w-5 mr-1"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M11 5h2m2 0h2m-4 4h2m-2 4h2m-2 4h2m-6-4h2m-4 4h2m-2-8h2M4 4h16v16H4z" />
                            </svg>
                            Edit
                        </a>

                        {{-- 🗑️ Hapus --}}
                        <form action="{{ route('product-deleted', $product->id) }}"
                              method="POST"
                              class="inline delete-form flex items-center text-red-600 hover:text-red-700 transition">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="flex items-center btn-delete">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="h-5 w-5 mr-1"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M6 18L18 6M6 6l12 12" />
                                </svg>
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-gray-500">
                        Produk tidak ditemukan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- 📑 Pagination --}}
    <div class="mt-4">
        {{ $products->appends(request()->query())->links() }}
    </div>
</div>

{{-- SweetAlert2 untuk konfirmasi dan notifikasi --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        //  Alert sukses/gagal dari session
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Sukses',
                text: @json(session('success')),
                timer: 2000,
                showConfirmButton: false
            });
        @endif

        @if (session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: @json(session('error')),
                confirmButtonText: 'Tutup'
            });
        @endif

        //  Konfirmasi hapus
        document.querySelectorAll('.btn-delete').forEach(btn => {
            btn.addEventListener('click', function () {
                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: 'Data akan dihapus permanen!',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, hapus',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.closest('form').submit();
                    }
                });
            });
        });
    });
</script>
@endsection
