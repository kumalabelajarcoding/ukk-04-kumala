<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Illuminate\Http\Request;

class ChatbotController extends Controller
{
    // Menerima pesan chat dari siswa
    public function processMessage(Request $request)
    {
        $message = strtolower(trim($request->message));
        if (empty($message)) {
            return response()->json([
                'type' => 'text',
                'text' => 'Silakan ketik buku apa yang ingin dicari.'
            ]);
        }

        // 1. Ekstraksi Tahun (misal: "th 1945", "tahun 2024", "thn 2023", "1999")
        $tahun = null;
        if (preg_match('/(?:tahun|thn|th)?\s*(\d{4})/i', $message, $matches)) {
            $tahun = $matches[1];
        }

        // 2. Stop-word Removal: hapus kata-kata pengantar yang tidak penting dalam pencarian
        $stopwords = [
            'tolong', 'cari', 'carikan', 'buku', 'tentang', 'yang', 'terbit', 'di', 'pada',
            'tahun', 'thn', 'th', 'aku', 'saya', 'ingin', 'mau', 'pinjam', 'ada', 'ga', 'gak',
            'apakah', 'buat', 'untuk', 'keluaran', 'menampilkan', 'tampilkan'
        ];
        
        $keywordsRaw = $message;
        // Hapus juga angka tahun yang sudah diekstrak agar tidak ikut tercari sebagai judul
        if ($tahun) {
            $keywordsRaw = str_replace($tahun, '', $keywordsRaw);
        }

        // Buang stopwords
        $words = explode(' ', $keywordsRaw);
        $filteredWords = array_filter($words, function($w) use ($stopwords) {
            return !in_array(trim($w), $stopwords) && strlen(trim($w)) > 1;
        });

        $searchKeyword = implode(' ', $filteredWords);

        // 3. Bangun Query Pencarian Buku
        $query = Buku::query();

        if ($tahun) {
            $query->where('tahun_terbit', $tahun);
        }

        if (!empty($searchKeyword)) {
            $query->where(function($q) use ($searchKeyword) {
                $q->where('judul', 'like', '%' . $searchKeyword . '%')
                  ->orWhere('pengarang', 'like', '%' . $searchKeyword . '%')
                  ->orWhere('kategori', 'like', '%' . $searchKeyword . '%');
            });
        }

        // Ambil maksimal 3 hasil teratas agar chat tidak kepanjangan
        $results = $query->limit(3)->get();

        // 4. Bangun Response
        if ($results->isEmpty()) {
            $reply = "Maaf, ";
            if ($searchKeyword && $tahun) {
                $reply .= "aku tidak menemukan buku tentang \"<b>" . htmlspecialchars($searchKeyword) . "</b>\" yang terbit tahun <b>" . $tahun . "</b>.";
            } elseif ($tahun) {
                $reply .= "aku tidak menemukan buku yang terbit tahun <b>" . $tahun . "</b>.";
            } elseif ($searchKeyword) {
                $reply .= "aku tidak menemukan buku tentang \"<b>" . htmlspecialchars($searchKeyword) . "</b>\".";
            } else {
                $reply .= "aku tidak bisa memahami pencarianmu. Bisa berikan judul atau pengarangnya?";
            }
            return response()->json(['type' => 'text', 'text' => $reply]);
        }

        // Jika ada hasil, buat response HTML list buku
        $replyHtml = "<div style='margin-bottom:8px;'>Berikut buku yang aku temukan:</div>";
        $replyHtml .= "<div style='display:flex;flex-direction:column;gap:10px;'>";

        foreach ($results as $buku) {
            $urlPinjam = route('siswa.peminjaman.create', $buku);
            $stokLabel = $buku->stok_tersedia > 0 
                ? "<span style='color:#10b981;font-size:10px;font-weight:600;'>$buku->stok_tersedia Tersedia</span>"
                : "<span style='color:#ef4444;font-size:10px;font-weight:600;'>HABIS</span>";

            $btnHtml = $buku->stok_tersedia > 0
                ? "<a href='$urlPinjam' style='display:inline-block;margin-top:8px;background:#6366f1;color:#fff;text-decoration:none;font-size:11px;padding:4px 10px;border-radius:4px;font-weight:600;'>Pinjam Buku Ini</a>"
                : "<span style='display:inline-block;margin-top:8px;background:#475569;color:#cbd5e1;font-size:11px;padding:4px 10px;border-radius:4px;font-weight:600;opacity:0.6;'>Stok Habis</span>";

            $replyHtml .= "
                <div style='background:rgba(0,0,0,0.2);border:1px solid #334155;border-radius:8px;padding:10px;display:flex;gap:12px;align-items:flex-start;'>
                    <div style='width:40px;height:55px;background:linear-gradient(135deg,#3b82f6,#8b5cf6);border-radius:4px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:16px;flex-shrink:0;'>
                        <i class='fas fa-book'></i>
                    </div>
                    <div>
                        <div style='font-size:12px;font-weight:700;color:#e2e8f0;line-height:1.2;margin-bottom:2px;'>$buku->judul</div>
                        <div style='font-size:10px;color:#94a3b8;margin-bottom:4px;'>$buku->pengarang · $buku->tahun_terbit</div>
                        $stokLabel
                        <br>
                        $btnHtml
                    </div>
                </div>
            ";
        }
        $replyHtml .= "</div>";

        if ($query->count() > 3) {
            $sisa = $query->count() - 3;
            $katalogUrl = route('siswa.katalog') . ($searchKeyword ? '?search='.urlencode($searchKeyword) : '');
            $replyHtml .= "<div style='margin-top:10px;font-size:11px;text-align:center;'><a href='$katalogUrl' style='color:#818cf8;text-decoration:none;'>+ $sisa buku lainnya di Katalog</a></div>";
        }

        return response()->json([
            'type' => 'html',
            'html' => $replyHtml
        ]);
    }
}
