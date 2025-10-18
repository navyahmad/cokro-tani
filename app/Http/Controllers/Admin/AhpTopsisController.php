<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ahp;
use App\Models\Ahps;
use App\Models\Topsis;
use App\Models\Komoditas;
use App\Models\Wilayah;
use App\Models\HasilPanen;
use App\Models\DistribusiPupuk;
use App\Models\AlokasiPupuk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AhpTopsisController extends Controller
{
    public function index()
    {
        $komoditasList = Komoditas::all();
        $tahunList = ['2023', '2024', '2025'];
        
        return view('admin.ahp-topsis.index', compact('komoditasList', 'tahunList'));
    }

    public function getData(Request $request)
    {
        $request->validate([
            'tahun' => 'required|in:2023,2024,2025',
            'komoditas_id' => 'required|exists:komoditas,id',
        ]);

        $tahun = $request->tahun;
        $komoditasId = $request->komoditas_id;

        // Ambil data real dari database - Total seluruh Jawa Timur
        $totalLuasLahan = HasilPanen::where('tahun', $tahun)
            ->where('komoditas_id', $komoditasId)
            ->sum('luas_lahan');

        // Distribusi pupuk sekarang berdasarkan wilayah saja (tanpa komoditas_id)
        $totalDistribusiUrea = DistribusiPupuk::whereHas('alokasiPupuk', function($query) use ($tahun) {
                $query->where('tahun', $tahun);
            })
            ->sum('distribusi_urea');

        $totalDistribusiNpk = DistribusiPupuk::whereHas('alokasiPupuk', function($query) use ($tahun) {
                $query->where('tahun', $tahun);
            })
            ->sum('distribusi_npk');

        $totalAlokasiUrea = AlokasiPupuk::where('tahun', $tahun)->sum('alokasi_urea');
        $totalAlokasiNpk = AlokasiPupuk::where('tahun', $tahun)->sum('alokasi_npk');

        // Data untuk form
        $dataReal = [
            'luas_lahan' => $totalLuasLahan,
            'alokasi_urea' => $totalAlokasiUrea,
            'distribusi_urea' => $totalDistribusiUrea,
            'alokasi_npk' => $totalAlokasiNpk,
            'distribusi_npk' => $totalDistribusiNpk,
        ];

        $komoditasList = Komoditas::all();
        $tahunList = ['2023', '2024', '2025'];
        $selectedKomoditas = Komoditas::find($komoditasId);

        return view('admin.ahp-topsis.index', compact(
            'komoditasList', 
            'tahunList', 
            'dataReal', 
            'tahun', 
            'komoditasId',
            'selectedKomoditas'
        ));
    }

    public function hitungBobot(Request $request)
    {
        $request->validate([
            'tahun' => 'required|in:2023,2024,2025',
            'komoditas_id' => 'required|exists:komoditas,id',
            'luas_lahan' => 'required|numeric|min:0',
            'alokasi_urea' => 'required|numeric|min:0',
            'distribusi_urea' => 'required|numeric|min:0',
            'alokasi_npk' => 'required|numeric|min:0',
            'distribusi_npk' => 'required|numeric|min:0',
        ]);

        // Hitung total untuk normalisasi
        $total = $request->luas_lahan + $request->alokasi_urea + 
                $request->distribusi_urea + $request->alokasi_npk + 
                $request->distribusi_npk;

        // Hitung bobot AHP (normalisasi)
        $bobot = [
            'luas_lahan' => round($request->luas_lahan / $total, 3),
            'alokasi_urea' => round($request->alokasi_urea / $total, 3),
            'distribusi_urea' => round($request->distribusi_urea / $total, 3),
            'alokasi_npk' => round($request->alokasi_npk / $total, 3),
            'distribusi_npk' => round($request->distribusi_npk / $total, 3),
            'total' => 1.000
        ];

        // Simpan input asli
        $input = [
            'tahun' => $request->tahun,
            'komoditas_id' => $request->komoditas_id,
            'luas_lahan' => $request->luas_lahan,
            'alokasi_urea' => $request->alokasi_urea,
            'distribusi_urea' => $request->distribusi_urea,
            'alokasi_npk' => $request->alokasi_npk,
            'distribusi_npk' => $request->distribusi_npk,
        ];

        $komoditasList = Komoditas::all();
        $tahunList = ['2023', '2024', '2025'];
        $selectedKomoditas = Komoditas::find($request->komoditas_id);

        return view('admin.ahp-topsis.index', compact('bobot', 'input', 'komoditasList', 'tahunList', 'selectedKomoditas'));
    }
public function calculate(Request $request)
{
    $request->validate([
        'tahun' => 'required|in:2023,2024,2025',
        'komoditas_id' => 'required|exists:komoditas,id',
        'bobot' => 'required|array',
        'wilayah_id' => 'required|array|min:1', // Update validasi
    ]);

    DB::beginTransaction();
    try {
        $tahun = $request->tahun;
        $komoditasId = $request->komoditas_id;
        $bobot = $request->bobot;

        // Simpan ke tabel AHP
        $ahp = Ahps::updateOrCreate(
            [
                'tahun' => $tahun,
                'komoditas_id' => $komoditasId,
            ],
            [
                'luas_lahan' => $request->input_luas_lahan ?? 0,
                'alokasi_urea' => $request->input_alokasi_urea ?? 0,
                'distribusi_urea' => $request->input_distribusi_urea ?? 0,
                'alokasi_npk' => $request->input_alokasi_npk ?? 0,
                'distribusi_npk' => $request->input_distribusi_npk ?? 0,
                'bobot_luas_lahan' => $bobot['luas_lahan'],
                'bobot_alokasi_urea' => $bobot['alokasi_urea'],
                'bobot_distribusi_urea' => $bobot['distribusi_urea'],
                'bobot_alokasi_npk' => $bobot['alokasi_npk'],
                'bobot_distribusi_npk' => $bobot['distribusi_npk'],
                'total' => $bobot['total'],
            ]
        );

        // Prepare data kabupaten - PERBAIKAN DI SINI
        $kabupatenData = [];
        $wilayahIds = $request->wilayah_id; // Array wilayah_id dari form
        
        foreach ($wilayahIds as $index => $wilayahId) {
            if (!$wilayahId) continue; // Skip jika wilayah_id kosong
            
            $kabupatenData[] = [
                'wilayah_id' => $wilayahId, // Langsung gunakan wilayah_id dari form
                'luas_lahan' => floatval($request->input("data.$index.luas_lahan", 0)),
                'alokasi_urea' => floatval($request->input("data.$index.alokasi_urea", 0)),
                'distribusi_urea' => floatval($request->input("data.$index.distribusi_urea", 0)),
                'alokasi_npk' => floatval($request->input("data.$index.alokasi_npk", 0)),
                'distribusi_npk' => floatval($request->input("data.$index.distribusi_npk", 0)),
            ];
        }

        // Validasi ada data kabupaten
        if (empty($kabupatenData)) {
            DB::rollback();
            return back()->with('error', 'Data kabupaten tidak boleh kosong!');
        }

        // Hitung TOPSIS dan simpan
        $this->calculateAndSaveTOPSIS($kabupatenData, $bobot, $ahp, $tahun, $komoditasId);

        DB::commit();

        return redirect()->route('admin.ahp-topsis.result', [
            'tahun' => $tahun,
            'komoditas_id' => $komoditasId
        ])->with('success', 'Perhitungan AHP & TOPSIS berhasil disimpan!');

    } catch (\Exception $e) {
        DB::rollback();
        return back()->with('error', 'Gagal melakukan perhitungan: ' . $e->getMessage());
    }
}
    private function calculateAndSaveTOPSIS($data, $bobot, $ahp, $tahun, $komoditasId)
    {
        $kriteria = ['luas_lahan', 'alokasi_urea', 'distribusi_urea', 'alokasi_npk', 'distribusi_npk'];
        
        // Step 1: Normalisasi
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
            $normalized[$index] = $item;
            foreach ($kriteria as $k) {
                $normalized[$index][$k . '_norm'] = $sumSquares[$k] != 0 ? 
                    $item[$k] / $sumSquares[$k] : 0;
            }
        }

        // Step 2: Matriks Terbobot
        $weighted = [];
        foreach ($normalized as $index => $item) {
            $weighted[$index] = $item;
            foreach ($kriteria as $k) {
                $weighted[$index][$k . '_weighted'] = $item[$k . '_norm'] * floatval($bobot[$k]);
            }
        }

        // Step 3: Solusi Ideal
        $idealPositive = [];
        $idealNegative = [];
        
        foreach ($kriteria as $k) {
            $values = array_column($weighted, $k . '_weighted');
            $idealPositive[$k] = max($values);
            $idealNegative[$k] = min($values);
        }

        // Step 4 & 5: Jarak dan Preferensi
        $preferences = [];
        foreach ($weighted as $item) {
            $distPos = 0;
            $distNeg = 0;
            
            foreach ($kriteria as $k) {
                $distPos += pow($item[$k . '_weighted'] - $idealPositive[$k], 2);
                $distNeg += pow($item[$k . '_weighted'] - $idealNegative[$k], 2);
            }
            
            $distPos = sqrt($distPos);
            $distNeg = sqrt($distNeg);
            $total = $distPos + $distNeg;
            
            $preferences[] = [
                'wilayah_id' => $item['wilayah_id'],
                'nilai_preferensi' => $total != 0 ? round($distNeg / $total, 4) : 0
            ];
        }

        // Step 6: Ranking
        usort($preferences, function($a, $b) {
            return $b['nilai_preferensi'] <=> $a['nilai_preferensi'];
        });

        // Hapus data TOPSIS lama
        Topsis::where('tahun', $tahun)
            ->where('komoditas_id', $komoditasId)
            ->delete();

        // Simpan ke database
        foreach ($preferences as $index => $pref) {
            if ($pref['wilayah_id']) {
                Topsis::create([
                    'tahun' => $tahun,
                    'komoditas_id' => $komoditasId,
                    'wilayah_id' => $pref['wilayah_id'],
                    'ahp_id' => $ahp->id,
                    'nilai_preferensi' => $pref['nilai_preferensi'],
                    'ranking' => $index + 1,
                ]);
            }
        }

        return $preferences;
    }

    public function result(Request $request)
    {
        $tahun = $request->tahun;
        $komoditasId = $request->komoditas_id;

        $ahp = Ahps::where('tahun', $tahun)
            ->where('komoditas_id', $komoditasId)
            ->first();

        if (!$ahp) {
            return redirect()->route('admin.ahp-topsis.index')
                ->with('error', 'Data AHP tidak ditemukan. Silakan lakukan perhitungan terlebih dahulu.');
        }

        $topsis = Topsis::with(['wilayah', 'komoditas'])
            ->where('tahun', $tahun)
            ->where('komoditas_id', $komoditasId)
            ->orderBy('ranking')
            ->get();

        $komoditas = Komoditas::find($komoditasId);

        // Data detail per wilayah
        $wilayahDetails = [];
        foreach ($topsis as $item) {
            $hasilPanen = HasilPanen::where('tahun', $tahun)
                ->where('komoditas_id', $komoditasId)
                ->where('wilayah_id', $item->wilayah_id)
                ->first();

            $distribusi = DistribusiPupuk::where('wilayah_id', $item->wilayah_id)
                ->whereHas('alokasiPupuk', function($query) use ($tahun) {
                    $query->where('tahun', $tahun);
                })
                ->first();

            $alokasi = AlokasiPupuk::where('tahun', $tahun)
                ->where('wilayah_id', $item->wilayah_id)
                ->first();

            $wilayahDetails[] = [
                'wilayah' => $item->wilayah,
                'ranking' => $item->ranking,
                'nilai_preferensi' => $item->nilai_preferensi,
                'luas_lahan' => $hasilPanen->luas_lahan ?? 0,
                'alokasi_urea' => $alokasi->alokasi_urea ?? 0,
                'distribusi_urea' => $distribusi->distribusi_urea ?? 0,
                'alokasi_npk' => $alokasi->alokasi_npk ?? 0,
                'distribusi_npk' => $distribusi->distribusi_npk ?? 0,
            ];
        }

        return view('admin.ahp-topsis.result', compact('ahp', 'topsis', 'komoditas', 'tahun', 'wilayahDetails'));
    }

    public function history()
    {
        $results = Ahps::with('komoditas')
            ->orderBy('tahun', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.ahp-topsis.history', compact('results'));
    }
   public function getWilayahData(Request $request)
{
    try {
        
        $wilayahId = $request->wilayah_id;
        $tahun = $request->tahun;

        // Validasi input
        if (!$wilayahId || !$tahun) {
            \Log::info('Validation failed', [
                'wilayah_id' => $wilayahId,
                'tahun' => $tahun
            ]);
            return response()->json([
                'luas_lahan' => 0,
                'distribusi_urea' => 0,
                'distribusi_npk' => 0,
                'alokasi_urea' => 0,
                'alokasi_npk' => 0,
            ]);
        }

        // Ambil data hasil panen - Total semua komoditas di wilayah tersebut
        $totalLuasLahan = HasilPanen::where('wilayah_id', $wilayahId)
            ->where('tahun', $tahun)
            ->sum('luas_lahan');

        // Ambil data distribusi pupuk - Berdasarkan wilayah saja (tanpa komoditas_id)
        $distribusiUrea = DistribusiPupuk::where('wilayah_id', $wilayahId)
            ->whereHas('alokasiPupuk', function($query) use ($tahun) {
                $query->where('tahun', $tahun);
            })
            ->sum('distribusi_urea');

        $distribusiNpk = DistribusiPupuk::where('wilayah_id', $wilayahId)
            ->whereHas('alokasiPupuk', function($query) use ($tahun) {
                $query->where('tahun', $tahun);
            })
            ->sum('distribusi_npk');

        // Ambil data alokasi pupuk
        $alokasiUrea = AlokasiPupuk::where('wilayah_id', $wilayahId)
            ->where('tahun', $tahun)
            ->sum('alokasi_urea');

        $alokasiNpk = AlokasiPupuk::where('wilayah_id', $wilayahId)
            ->where('tahun', $tahun)
            ->sum('alokasi_npk');


        return response()->json([
            'luas_lahan' => floatval($totalLuasLahan),
            'distribusi_urea' => floatval($distribusiUrea),
            'distribusi_npk' => floatval($distribusiNpk),
            'alokasi_urea' => floatval($alokasiUrea),
            'alokasi_npk' => floatval($alokasiNpk),
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'error' => $e->getMessage(),
            'luas_lahan' => 0,
            'distribusi_urea' => 0,
            'distribusi_npk' => 0,
            'alokasi_urea' => 0,
            'alokasi_npk' => 0,
        ], 500);
    }
}
}