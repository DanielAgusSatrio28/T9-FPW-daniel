@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto mt-10 bg-white p-6 rounded-lg shadow-lg">

    <h2 class="text-2xl font-bold mb-6 text-gray-700">Detail Produk</h2>

    <table class="w-full border-collapse border border-gray-300 text-left">
        <tr>
            <th class="border px-4 py-2 bg-gray-100 w-1/3">Nama Produk</th>
            <td class="border px-4 py-2">{{ $product->product_name }}</td>
        </tr>
        <tr>
            <th class="border px-4 py-2 bg-gray-100">Unit</th>
            <td class="border px-4 py-2">{{ $product->unit ?? '-' }}</td>
        </tr>
        <tr>
            <th class="border px-4 py-2 bg-gray-100">Type</th>
            <td class="border px-4 py-2">{{ $product->type ?? '-' }}</td>
        </tr>
        <tr>
            <th class="border px-4 py-2 bg-gray-100">Informasi</th>
            <td class="border px-4 py-2">{{ $product->information ?? '-' }}</td>
        </tr>
        <tr>
            <th class="border px-4 py-2 bg-gray-100">Jumlah (Qty)</th>
            <td class="border px-4 py-2">{{ $product->qty ?? 0 }}</td>
        </tr>
        <tr>
            <th class="border px-4 py-2 bg-gray-100">Produsen</th>
            <td class="border px-4 py-2">{{ $product->producer ?? '-' }}</td>
        </tr>
        <tr>
            <th class="border px-4 py-2 bg-gray-100">Harga</th>
            <td class="border px-4 py-2">
                @if($product->price)
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                @else
                    -
                @endif
            </td>
        </tr>
        <tr>
            <th class="border px-4 py-2 bg-gray-100">Dibuat Pada</th>
            <td class="border px-4 py-2">{{ $product->created_at->format('d M Y H:i') }}</td>
        </tr>
        <tr>
            <th class="border px-4 py-2 bg-gray-100">Diperbarui Terakhir</th>
            <td class="border px-4 py-2">{{ $product->updated_at->format('d M Y H:i') }}</td>
        </tr>
    </table>

    <div class="flex justify-end mt-6 space-x-3">
        <a href="{{ route('product-index') }}"
           class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">Kembali</a>
        <a href="{{ route('product-edit', $product->id) }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">Edit</a>
    </div>
</div>

{{-- SweetAlert2 --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    @if (session('success'))
        Swal.fire({ icon: 'success', title: 'Sukses', text: @json(session('success')), timer: 2000, showConfirmButton: false });
    @endif
    @if (session('error'))
        Swal.fire({ icon: 'error', title: 'Gagal', text: @json(session('error')), confirmButtonText: 'Tutup' });
    @endif
});
</script>
@endsection
