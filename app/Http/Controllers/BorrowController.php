<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\books;
use App\Models\borrows;

class BorrowController extends Controller
{
    /**
     * nambah dikit ngga ngaruh wkwk
     */
    public function borrow(Request $request)
    {
        // Validasi dulu ygy
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'user_id' => 'required|exists:users,id'
        ]);

        $book = books::find($request->book_id);
        $userId = $request->user_id;

        // Cek stok dulu, kalau kosonk gmn cb
        if (!$book || $book->stock < 1) {
            return redirect()->back()->with('error', 'Waduh! Bukunya lagi kosong nih (┬┬﹏┬┬)  Coba lagi nanti ya kak');
        }

        // Cek apakah pelaku(yang pinjem) udah pinjam buku ini dan belum balikin
        $existingBorrow = borrows::where('user_id', $userId)
            ->where('book_id', $book->id)
            ->whereNull('returned_at')
            ->first();

        if ($existingBorrow) {
            return redirect()->back()->with('error', 'Eh tunggu! Orang ini kayaknya udah pinjam buku ini dan belum balikin deh! ㆆ_ㆆ');
        }

        try {
            // transaksi Database 
            DB::transaction(function () use ($book, $userId) {
                // - stok buku
                $book->decrement('stock');

                // yang minjem - siapa, kapan, buku apa
                borrows::create([
                    'user_id' => $userId,
                    'book_id' => $book->id,
                    'borrowed_at' => now()
                ]);
            });

            return redirect()->back()->with('success', "Yeay! Buku '{$book->title}' berhasil dipinjam! Jangan lupa dibalikin ya ngab");

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Oops! Ada yang error nih (。_。) Coba lagi nanti ya!');
        }
    }

    /**
     * balikin bukunya wok
     */
    public function returnBook(Request $request)
    {
        $request->validate([
            'borrow_id' => 'required|exists:borrows,id'
        ]);

        $borrow = borrows::with('book')->find($request->borrow_id);

        // Cek apakah udah dibalikin
        if ($borrow->returned_at) {
            return redirect()->back()->with('error', 'Buku ini udah dibalikin kok! ^_^');
        }

        try {
            // transaksi Database lagi, ya.. lagi
            DB::transaction(function () use ($borrow) {
                // Update peminjaman
                $borrow->update([
                    'returned_at' => now()
                ]);

                // Tambah stok buku kembali
                $borrow->book->increment('stock');
            });

            return redirect()->back()->with('success', "Thanks! Buku '{$borrow->book->title}' berhasil dikembalikan!");

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Oops! Ada kendala teknis nih (。_。) Coba lagi ya!');
        }
    }

    /**
     * bwat lihat history yang minjam
     */
    public function myBorrows(Request $request)
    {
        $userId = $request->get('user_id', 1); // Default user ID 1
        
        $borrows = borrows::with('book')
            ->where('user_id', $userId)
            ->orderBy('borrowed_at', 'desc')
            ->get();

        return view('borrows.my-borrows', compact('borrows'));
    }

    /**
     * waspada admin sedang memantau peminjaman
     */
    public function index()
    {
        $borrows = borrows::with(['user', 'book'])
            ->orderBy('borrowed_at', 'desc')
            ->get();

        return view('borrows.index', compact('borrows'));
    }
}
