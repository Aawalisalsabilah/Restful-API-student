<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // 1. LIHAT SEMUA BUKU
    public function index()
    {
        $books = Book::all();
        return response()->json([
            'success' => true,
            'data'    => $books
        ], 200);
    }

    // 2. SIMPAN BUKU (Ini yang tadi kamu coba)
    public function store(Request $request)
    {
        $book = Book::create([
            'judul' => $request->judul,
            'penulis' => $request->penulis,
            'tahun' => $request->tahun,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Buku Berhasil Ditambahkan!',
            'data'    => $book
        ], 201);
    }

    // 3. LIHAT SATU BUKU (Berdasarkan ID)
    public function show($id)
    {
        $book = Book::find($id);
        if ($book) {
            return response()->json(['success' => true, 'data' => $book], 200);
        }
        return response()->json(['success' => false, 'message' => 'Buku gak ketemu!'], 404);
    }

    // 4. HAPUS BUKU
    public function destroy($id)
    {
        $book = Book::find($id);
        if ($book) {
            $book->delete();
            return response()->json(['success' => true, 'message' => 'Buku berhasil dihapus!'], 200);
        }
        return response()->json(['success' => false, 'message' => 'Buku emang gak ada!'], 404);
    }
}
