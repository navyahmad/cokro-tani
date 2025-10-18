<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SimulasiController extends Controller
{
    public function index()
    {
        return view('admin.simulasi.index');
    }

    public function hitungBobot(Request $request)
    {
        $request->validate([
            'luas_lahan' => 'required|numeric|min:0',
            'alokasi_urea' => 'required|numeric|min:0',
            'distribusi_urea' => 'required|numeric|min:0',
            'alokasi_za' => 'required|numeric|min:0',
            'distribusi_za' => 'required|numeric|min:0',
            'alokasi_npk' => 'required|numeric|min:0',
            'distribusi_npk' => 'required|numeric|min:0',
            'komoditas' => 'required|string',
        ]);

        // Hitung total untuk normalisasi
        $total = $request->luas_lahan + $request->alokasi_urea + 
                $request->distribusi_urea + $request->alokasi_za + 
                $request->distribusi_za + $request->alokasi_npk + 
                $request->distribusi_npk;

        // Hitung bobot AHP (normalisasi)
        $bobot = [
            'luas_lahan' => round($request->luas_lahan / $total, 3),
            'alokasi_urea' => round($request->alokasi_urea / $total, 3),
            'distribusi_urea' => round($request->distribusi_urea / $total, 3),
            'alokasi_za' => round($request->alokasi_za / $total, 3),
            'distribusi_za' => round($request->distribusi_za / $total, 3),
            'alokasi_npk' => round($request->alokasi_npk / $total, 3),
            'distribusi_npk' => round($request->distribusi_npk / $total, 3),
            'komoditas' => 0.000,
            'total' => 1.000
        ];

        // Simpan input asli
        $input = [
            'luas_lahan' => $request->luas_lahan,
            'alokasi_urea' => $request->alokasi_urea,
            'distribusi_urea' => $request->distribusi_urea,
            'alokasi_za' => $request->alokasi_za,
            'distribusi_za' => $request->distribusi_za,
            'alokasi_npk' => $request->alokasi_npk,
            'distribusi_npk' => $request->distribusi_npk,
            'komoditas' => $request->komoditas,
        ];

        return view('admin.simulasi.index', compact('bobot', 'input'));
    }

    public function hitungRanking(Request $request)
    {
        $request->validate([
            'bobot' => 'required|array',
            'kabupaten' => 'required|array|min:1',
        ]);

        $bobot = $request->bobot;
        $kabupatenData = [];

        foreach ($request->kabupaten as $index => $nama) {
            $kabupatenData[] = [
                'nama' => $nama,
                'luas_lahan' => floatval($request->input("data.$index.luas_lahan", 0)),
                'alokasi_urea' => floatval($request->input("data.$index.alokasi_urea", 0)),
                'distribusi_urea' => floatval($request->input("data.$index.distribusi_urea", 0)),
                'alokasi_za' => floatval($request->input("data.$index.alokasi_za", 0)),
                'distribusi_za' => floatval($request->input("data.$index.distribusi_za", 0)),
                'alokasi_npk' => floatval($request->input("data.$index.alokasi_npk", 0)),
                'distribusi_npk' => floatval($request->input("data.$index.distribusi_npk", 0)),
                'komoditas' => $request->input("data.$index.komoditas", 'Padi'),
            ];
        }

        // Hitung TOPSIS
        $topsis = $this->calculateTOPSIS($kabupatenData, $bobot);

        // Reconstruct bobot for display
        $bobotDisplay = [
            'luas_lahan' => $bobot['luas_lahan'],
            'alokasi_urea' => $bobot['alokasi_urea'],
            'distribusi_urea' => $bobot['distribusi_urea'],
            'alokasi_za' => $bobot['alokasi_za'],
            'distribusi_za' => $bobot['distribusi_za'],
            'alokasi_npk' => $bobot['alokasi_npk'],
            'distribusi_npk' => $bobot['distribusi_npk'],
            'komoditas' => $bobot['komoditas'] ?? 0.000,
            'total' => $bobot['total'],
        ];

        return view('admin.simulasi.index', compact('bobotDisplay', 'kabupatenData', 'topsis'));
    }

    private function calculateTOPSIS($data, $bobot)
    {
        if (empty($data)) {
            return [];
        }

        $kriteria = ['luas_lahan', 'alokasi_urea', 'distribusi_urea', 'alokasi_za', 'distribusi_za', 'alokasi_npk', 'distribusi_npk'];
        
        // Step 1: Normalisasi Matriks
        $sumSquares = [];
        foreach ($kriteria as $k) {
            $sumSquares[$k] = 0;
            foreach ($data as $item) {
                $sumSquares[$k] += pow($item[$k], 2);
            }
            $sumSquares[$k] = sqrt($sumSquares[$k]);
        }

        $normalized = [];
        foreach ($data as $index => $item) {
            $normalized[$index] = ['nama' => $item['nama']];
            foreach ($kriteria as $k) {
                $normalized[$index][$k] = $sumSquares[$k] != 0 ? 
                    $item[$k] / $sumSquares[$k] : 0;
            }
        }

        // Step 2: Matriks Ternormalisasi Terbobot
        $weighted = [];
        foreach ($normalized as $index => $item) {
            $weighted[$index] = ['nama' => $item['nama']];
            foreach ($kriteria as $k) {
                $weighted[$index][$k] = $item[$k] * floatval($bobot[$k]);
            }
        }

        // Step 3: Solusi Ideal Positif dan Negatif
        $idealPositive = [];
        $idealNegative = [];
        
        foreach ($kriteria as $k) {
            $values = array_column($weighted, $k);
            $idealPositive[$k] = max($values);
            $idealNegative[$k] = min($values);
        }

        // Step 4: Jarak ke Solusi Ideal
        $distances = [];
        foreach ($weighted as $index => $item) {
            $distPos = 0;
            $distNeg = 0;
            
            foreach ($kriteria as $k) {
                $distPos += pow($item[$k] - $idealPositive[$k], 2);
                $distNeg += pow($item[$k] - $idealNegative[$k], 2);
            }
            
            $distances[$index] = [
                'nama' => $item['nama'],
                'positive' => sqrt($distPos),
                'negative' => sqrt($distNeg)
            ];
        }

        // Step 5: Nilai Preferensi
        $preferences = [];
        foreach ($distances as $index => $dist) {
            $total = $dist['positive'] + $dist['negative'];
            $preferences[$index] = [
                'nama' => $dist['nama'],
                'nilai_preferensi' => $total != 0 ? round($dist['negative'] / $total, 4) : 0
            ];
        }

        // Step 6: Ranking
        usort($preferences, function($a, $b) {
            return $b['nilai_preferensi'] <=> $a['nilai_preferensi'];
        });

        foreach ($preferences as $index => $pref) {
            $preferences[$index]['ranking'] = $index + 1;
        }

        return $preferences;
    }
}