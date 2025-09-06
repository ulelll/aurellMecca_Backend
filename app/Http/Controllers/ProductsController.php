<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        // $page = $request->input('start', 0);
        $per_page = $request->input('per_page', 10);

        $query = \App\Models\Product::query();
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('sku', 'like', "%$search%")
                  ->orWhere('name', 'like', "%$search%")
                  ->orWhere('status', 'like', "%$search%") ;
            });
        }

        // $total = $query->count();
        // $data = $query->skip($page * $per_page)->take($length)->get();
        $data = $query->paginate($per_page);

        return response()->json([
            'success' => true,
            'message' => 'Data produk berhasil di-load',
            'data' => $data->items(),
            'meta' => [
                'total' => $data->total(),
                'per_page' => $per_page,
                'current_page' => $data->currentPage(),
                'last_page' => ceil($data->total() / $per_page),
            ]
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // unused
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'sku' => 'required|string|max:50|unique:products,sku',
            'name' => 'required|string|max:100',
            'hpp' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
            'status' => 'required|string|max:20',
        ]);

        try {
            $product = \App\Models\Product::create($validated);
            return response()->json([
                'success' => true,
                'message' => 'Produk berhasil ditambahkan',
                'data' => $product
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan produk: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = \App\Models\Product::find($id);
        if ($product) {
            return response()->json([
                'success' => true,
                'message' => 'Detail produk ditemukan',
                'data' => $product
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan',
            ], 404);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // unused
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $product = \App\Models\Product::find($id);
        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan',
            ], 404);
        }
        $validated = $request->validate([
            'sku' => 'required|string|max:50|unique:products,sku,' . $id,
            'name' => 'required|string|max:100',
            'hpp' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
            'status' => 'required|string|max:20',
        ]);
        try {
            $product->update($validated);
            return response()->json([
                'success' => true,
                'message' => 'Produk berhasil diupdate',
                'data' => $product
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate produk: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = \App\Models\Product::find($id);
        if ($product) {
            try {
                $product->delete();
                return response()->json([
                    'success' => true,
                    'message' => 'Produk berhasil dihapus',
                ]);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menghapus produk: ' . $e->getMessage(),
                ], 500);
            }
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan',
            ], 404);
        }
    }
}
