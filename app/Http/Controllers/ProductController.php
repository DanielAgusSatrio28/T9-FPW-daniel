<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    /** =======================================================
     *  TAMPIL DATA PRODUK  (Index + Search + Sorting + Pagination)
     *  ======================================================= */
    public function index(Request $request)
    {
        $query = Product::query();

        // --- Search ---
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('product_name', 'like', "%{$search}%")
                  ->orWhere('information', 'like', "%{$search}%");
            });
        }

        // --- Sorting ---
        $allowedSorts = ['unit', 'type', 'information', 'qty', 'producer', 'product_name', 'id'];
        $sort = $request->get('sort', 'id');
        $direction = $request->get('direction', 'asc') === 'desc' ? 'desc' : 'asc';

        if (!in_array($sort, $allowedSorts)) {
            $sort = 'id';
        }

        $query->orderBy($sort, $direction);

        // --- Pagination ---
        $products = $query->paginate(5)->appends($request->query());

        return view('master-data.product-master.index-product', compact('products', 'sort', 'direction'));
    }

    /** =======================================================
     *  HALAMAN CREATE PRODUK
     *  ======================================================= */
    public function create()
    {
        return view('master-data.product-master.create-product');
    }

    /** =======================================================
     *  SIMPAN PRODUK BARU (dengan alert)
     *  ======================================================= */
    public function store(Request $request)
    {
        $data = $request->validate([
            'product_name' => 'required|string|max:255',
            'unit'         => 'nullable|string|max:50',
            'type'         => 'nullable|string|max:50',
            'information'  => 'nullable|string',
            'qty'          => 'nullable|integer',
            'producer'     => 'nullable|string|max:100',
            'price'        => 'nullable|numeric',
        ]);

        try {
            Product::create($data);
            return redirect()->route('product-index')->with('success', 'Produk berhasil ditambahkan.');
        } catch (\Throwable $e) {
            Log::error('Gagal tambah produk: '.$e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan produk. Silakan coba lagi.');
        }
    }

    /** =======================================================
     *  TAMPIL DETAIL PRODUK
     *  ======================================================= */
    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('master-data.product-master.detail-product', compact('product'));
    }

    /** =======================================================
     *  EDIT PRODUK
     *  ======================================================= */
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('master-data.product-master.edit-product', compact('product'));
    }

    /** =======================================================
     *  UPDATE PRODUK (dengan alert)
     *  ======================================================= */
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'product_name' => 'required|string|max:255',
            'unit'         => 'nullable|string|max:50',
            'type'         => 'nullable|string|max:50',
            'information'  => 'nullable|string',
            'qty'          => 'nullable|integer',
            'producer'     => 'nullable|string|max:100',
            'price'        => 'nullable|numeric',
        ]);

        $product = Product::findOrFail($id);

        try {
            $product->update($data);
            return redirect()->route('product-index')->with('success', 'Produk berhasil diperbarui.');
        } catch (\Throwable $e) {
            Log::error('Gagal update produk: '.$e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui produk.');
        }
    }

    /** =======================================================
     *  HAPUS PRODUK
     *  ======================================================= */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        try {
            $product->delete();
            return redirect()->route('product-index')->with('success', 'Produk berhasil dihapus.');
        } catch (\Throwable $e) {
            Log::error('Gagal hapus produk: '.$e->getMessage());
            return redirect()->route('product-index')->with('error', 'Gagal menghapus produk.');
        }
    }
}
