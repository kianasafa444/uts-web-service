<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    // GET /api/peminjaman
    public function index()
    {
        return response()->json(Peminjaman::with('book')->latest()->get());
    }

    // POST /api/peminjaman
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_peminjam' => 'required|string|max:255',
            'book_id' => 'required|exists:books,id',
        ]);

        $book = Book::findOrFail($data['book_id']);

        if ($book->stok <= 0) {
            return response()->json(
                [
                    'message' => 'Stok buku habis',
                ],
                400,
            );
        }

        // Kurangi stok
        $book->decrement('stok');

        // Simpan peminjaman
        $peminjaman = Peminjaman::create([
            'nama_peminjam' => $data['nama_peminjam'],
            'book_id' => $book->id,
            'tanggal_pinjam' => now()->toDateString(),
        ]);

        return response()->json(
            [
                'message' => 'Buku berhasil dipinjam',
                'data' => $peminjaman->load('book'),
            ],
            201,
        );
    }

    // PUT /api/peminjaman/{id}/kembali
    public function kembali($id)
    {
        $peminjaman = Peminjaman::with('book')->findOrFail($id);

        if ($peminjaman->tanggal_kembali) {
            return response()->json(
                [
                    'message' => 'Buku sudah dikembalikan',
                ],
                400,
            );
        }

        // Set tanggal kembali
        $peminjaman->update([
            'tanggal_kembali' => now()->toDateString(),
        ]);

        // Tambah stok
        $peminjaman->book->increment('stok');

        return response()->json([
            'message' => 'Buku berhasil dikembalikan',
            'data' => $peminjaman,
        ]);
    }

    public function destroy($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        // optional: cek kalau belum dikembalikan
        if (!$peminjaman->tanggal_kembali) {
            return response()->json(
                [
                    'message' => 'Tidak bisa dihapus, buku belum dikembalikan',
                ],
                422,
            );
        }

        $peminjaman->delete();

        return response()->json([
            'message' => 'Peminjaman berhasil dihapus',
        ]);
    }
}
