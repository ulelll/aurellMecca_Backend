<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $per_page = $request->input('per_page', 10);

        $query = \App\Models\Transaction::query();

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('no_penjualan', 'like', "%$search%");
            });
        }

        $data = $query->paginate($per_page);

        return response()->json([
            'success' => true,
            'message' => 'Data transaksi berhasil di-load',
            'data' => $data->items(),
            'meta' => [
                'total' => $data->total(),
                'per_page' => $per_page,
                'current_page' => $data->currentPage(),
                'last_page' => $data->lastPage(),
            ]
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
            'discount_type' => 'nullable|in:percent,nominal',
            'discount_value' => 'nullable|numeric|min:0',
            'tax_value' => 'nullable|numeric|min:0',
            'status' => 'nullable|string|max:20',
        ]);

        DB::beginTransaction();

        try {
            $total = 0;
            $itemsData = [];

            foreach ($validated['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);

                if ($product->stock < $item['qty']) {
                    throw new \Exception("Stok produk {$product->name} tidak cukup");
                }

                $subtotal = $product->hpp * $item['qty'];
                $total += $subtotal;
                $itemsData[] = [
                    'product_id' => $product->id,
                    'amount' => $item['qty'], 
                    'total_price' => $subtotal, 
                ];


                $product->decrement('stock', $item['qty']);
            }

            $discount = 0;
            if (!empty($validated['discount_type']) && !empty($validated['discount_value'])) {
                if ($validated['discount_type'] === 'percent') {
                    $discount = $total * ($validated['discount_value'] / 100);
                } else {
                    $discount = $validated['discount_value'];
                }
            }

            $tax = 0;
            if (!empty($validated['tax_value'])) {
                $tax = $total * ($validated['tax_value'] / 100);
            }

            $finalTotal = $total - $discount + $tax;

            $noPenjualan = 'TRX-' . time();

            $transaction = Transaction::create([
                'no_penjualan' => $noPenjualan,
                'total_price' => $total,
                'discount_type' => $validated['discount_type'] ?? null,
                'discount_value' => $validated['discount_value'] ?? 0,
                'tax_value' => $validated['tax_value'] ?? 0,
                'final_price' => $finalTotal,
                'status' => $validated['status'] ?? 'completed',
            ]);

            foreach ($itemsData as $detail) {
                $detail['transaction_id'] = $transaction->id;
                TransactionDetail::create($detail);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil disimpan',
                'data' => $transaction->load('details.product'),
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan transaksi: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function show($id)
    {
        $transaction = Transaction::with('details.product')->find($id);

        if (!$transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Transaksi tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail transaksi ditemukan',
            'data' => $transaction,
        ]);
    }

    public function destroy($id)
    {
        $transaction = Transaction::with('details')->find($id);

        if (!$transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Transaksi tidak ditemukan',
            ], 404);
        }

        DB::beginTransaction();

        try {
            foreach ($transaction->details as $detail) {
                $product = Product::find($detail->product_id);
                if ($product) {
                    $product->increment('stock', $detail->amount);
                }
            }

            $transaction->details()->delete();
            $transaction->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil dihapus',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus transaksi: ' . $e->getMessage(),
            ], 500);
        }
    }
}
