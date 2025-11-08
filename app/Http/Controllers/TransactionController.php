<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with(['user', 'product'])->latest()->get();
        
        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        $products = Product::where('stock', '>', 0)->get();
        return view('transactions.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'amount' => 'required|integer|min:1',
            'type' => 'required|in:in,out',
            'notes' => 'nullable|string',
        ]);
        
        $product = Product::find($request->product_id);
        $amount = $request->amount;
        $type = $request->type;
        
        // Cek Logika Bisnis: Pengurangan Stok (Type 'out')
        if ($type == 'out') {
            if ($product->stock < $amount) {
                return back()->with('error', 'Gagal: Stok Produk ' . $product->name . ' tidak mencukupi (' . $product->stock . ')');
            }
        }
        
        // Gunakan Transaction DB untuk memastikan update stok dan pencatatan transaksi berjalan bersama
        DB::transaction(function () use ($request, $product, $amount, $type) {
            
            // 1. Catat Transaksi
            Transaction::create([
                'user_id' => auth()->id(),
                'product_id' => $request->product_id,
                'type' => $type,
                'amount' => $amount,
                'notes' => $request->notes,
            ]);

            // 2. Update Stok Produk
            if ($type == 'out') {
                $product->stock -= $amount;
            } elseif ($type == 'in') {
                $product->stock += $amount;
            }
            $product->save();
        });

        return redirect()->route('transactions.index')
                         ->with('success', 'Transaksi berhasil dicatat dan stok telah diperbarui.');
    }
    
    // Kita tidak menggunakan show, edit, update, destroy untuk transaksi
}