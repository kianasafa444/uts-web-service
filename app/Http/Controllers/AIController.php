<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Book;

class AIController extends Controller
{
    // 🔹 ANALISIS ADMIN
    public function recommend(Request $request)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'stok' => 'required|integer|min:0',
        ]);

        $prompt = "
        Anda adalah asisten perpustakaan.

        Data buku:
        Judul: {$data['judul']}
        Stok: {$data['stok']}

        Tugas:
        - Tentukan status stok (rendah/cukup/tinggi)
        - Berikan rekomendasi jumlah penambahan
        - Berikan alasan singkat
        ";

        $response = Http::withToken(env('GROQ_API_KEY'))
            ->withoutVerifying()  // Disable SSL verification for development
            ->post('https://api.groq.com/openai/v1/chat/completions', [
                'model' => 'llama-3.1-8b-instant',
                'messages' => [
                    ['role' => 'user', 'content' => $prompt],
                ],
            ]);

        if ($response->failed()) {
            return response()->json([
                'error' => 'Gagal konek ke AI: ' . ($response->json('error.message') ?? $response->body() ?? 'Tidak ada respons dari server AI')
            ], 500);
        }

        $recommendation = $response->json('choices.0.message.content');
        if (empty($recommendation)) {
            return response()->json([
                'error' => 'AI tidak memberikan respons yang valid.'
            ], 500);
        }

        return response()->json([
            'recommendation' => $recommendation
        ]);
    }

    // 🔹 CHAT MEMBER
    public function chat(Request $request)
    {
        $request->validate([
            'message' => 'required|string'
        ]);

        $books = Book::select('judul', 'stok')->get();

        $context = "Data buku:\n";
        foreach ($books as $b) {
            $context .= "- {$b->judul} (stok: {$b->stok})\n";
        }

        $prompt = "
        Anda adalah asisten perpustakaan.

        $context

        Pertanyaan user:
        {$request->message}

        Jawab dengan:
        - singkat
        - jelas
        - relevan dengan data
        ";

        $response = Http::withToken(env('GROQ_API_KEY'))
            ->withoutVerifying()  // Disable SSL verification for development
            ->post('https://api.groq.com/openai/v1/chat/completions', [
                'model' => 'llama-3.1-8b-instant',
                'messages' => [
                    ['role' => 'user', 'content' => $prompt],
                ],
            ]);

        if ($response->failed()) {
            return response()->json([
                'error' => 'AI gagal: ' . ($response->json('error.message') ?? $response->body() ?? 'Tidak ada respons dari server AI')
            ], 500);
        }

        $reply = $response->json('choices.0.message.content');
        if (empty($reply)) {
            return response()->json([
                'error' => 'AI tidak memberikan respons yang valid.'
            ], 500);
        }

        return response()->json([
            'reply' => $reply
        ]);
    }
}
