@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto mt-10 bg-white p-6 rounded-lg shadow-lg">

    <h2 class="text-2xl font-bold mb-4 text-gray-700">Edit Data Produk</h2>

    {{-- 📝 Form Edit Produk --}}
    <form action="{{ route('product-update', $product->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="product_name" class="block font-semibold text-gray-700">Nama Produk</label>
            <input type="text" name="product_name" id="product_name"
                   value="{{ old('product_name', $product->product_name) }}"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400" required>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="unit" class="block font-semibold text-gray-700">Unit</label>
                <input type="text" name="unit" id="unit"
                       value="{{ old('unit', $product->unit) }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400">
            </div>
            <div>
                <label for="type" class="block font-semibold text-gray-700">Type</label>
                <input type="text" name="type" id="type"
                       value="{{ old('type', $product->type) }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400">
            </div>
        </div>

        <div>
            <label for="information" class="block font-semibold text-gray-700">Informasi</label>
            <textarea name="information" id="information" rows="3"
                      class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400">{{ old('information', $product->information) }}</textarea>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="qty" class="block font-semibold text-gray-700">Jumlah (Qty)</label>
                <input type="number" name="qty" id="qty"
                       value="{{ old('qty', $product->qty) }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400">
            </div>
            <div>
                <label for="producer" class="block font-semibold text-gray-700">Produsen</label>
                <input type="text" name="producer" id="producer"
                       value="{{ old('producer', $product->producer) }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400">
            </div>
        </div>

        <div>
            <label for="price" class="block font-semibold text-gray-700">Harga</label>
            <input type="number" step="0.01" name="price" id="price"
                   value="{{ old('price', $product->price) }}"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400">
        </div>

        <div class="flex justify-end space-x-3 mt-6">
            <a href="{{ route('product-index') }}"
               class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">Kembali</a>
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                Update
            </button>
        </div>
    </form>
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
