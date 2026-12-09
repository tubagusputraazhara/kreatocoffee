<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Phpml\Association\Apriori;

class RekomendasiController extends Controller
{
    public function getRekomendasi(Request $request)
    {
        $cartItems = array_filter((array) $request->input('items', []), 'is_string');

        if (empty($cartItems)) {
            return response()->json([]);
        }

        // Aturan Apriori di-cache 10 menit agar tidak dihitung ulang setiap klik
        $rules = Cache::remember('apriori_rules', now()->addMinutes(10), function () {
            $transaksi = DB::table('detail_pemesanan')
                ->join('pemesanan', 'detail_pemesanan.id_pemesanan', '=', 'pemesanan.id_pemesanan')
                ->where('pemesanan.status', 'lunas')
                ->select('detail_pemesanan.id_pemesanan', 'detail_pemesanan.nama_menu')
                ->get();

            $dataset = [];
            foreach ($transaksi as $t) {
                $dataset[$t->id_pemesanan][] = $t->nama_menu;
            }
            $dataset = array_values(array_map('array_values', array_map('array_unique', $dataset)));

            if (count($dataset) < 2) {
                return [];
            }

            $associator = new Apriori(0.1, 0.3);
            $associator->train($dataset, []);

            return $associator->getRules();
        });

        $kandidat = [];
        foreach ($rules as $rule) {
            if (! array_intersect($rule['antecedent'], $cartItems)) {
                continue;
            }

            foreach ($rule['consequent'] as $rec) {
                if (in_array($rec, $cartItems, true)) {
                    continue;
                }

                $kandidat[$rec] = max($kandidat[$rec] ?? 0, $rule['confidence']);
            }
        }

        if (empty($kandidat)) {
            return response()->json([]);
        }

        arsort($kandidat);
        $menus = Menu::whereIn('nama_menu', array_keys($kandidat))->get()->keyBy('nama_menu');

        $rekomendasi = collect($kandidat)
            ->filter(fn ($conf, $nama) => $menus->has($nama))
            ->take(6)
            ->map(fn ($conf, $nama) => [
                'nama_menu'  => $nama,
                'harga'      => (int) round((float) $menus[$nama]->harga),
                'id_menu'    => $menus[$nama]->id_menu,
                'gambar'     => $menus[$nama]->gambar_url, // foto unggahan atau foto cadangan per jenis
                'confidence' => round($conf * 100) . '%',
            ])
            ->values();

        return response()->json($rekomendasi);
    }
}
