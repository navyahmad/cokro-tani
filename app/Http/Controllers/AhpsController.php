<?php

namespace App\Http\Controllers;

use App\Models\Ahps;
use App\Models\Topsis;
use App\Models\Komoditas;
use App\Models\HasilPanen;
use App\Models\AlokasiPupuk;
use Illuminate\Http\Request;
use App\Models\DistribusiPupuk;
use Illuminate\Support\Facades\DB;

class AhpsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $komoditasList = Komoditas::all();
        $tahunList = ['2023', '2024', '2025'];
        
        return view('admin.ahp-topsis.index', compact('komoditasList', 'tahunList'));
    }

    public function calculate(Request $request)
    {
        $request->validate([
            'tahun' => 'required|in:2023,2024,2025',
            'komoditas_id' => 'required|exists:komoditas,id',
            'bobot_luas_lahan' => 'required|numeric|min:0',
            'bobot_alokasi_urea' => 'required|numeric|min:0',
            'bobot_distribusi_urea' => 'required|numeric|min:0',
            'bobot_alokasi_npk' => 'required|numeric|min:0',
            'bobot_distribusi_npk' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            // Ambil data real dari database
            $tahun = $request->tahun;
            $komoditasId = $request->komoditas_id;

            // Total luas lahan per komoditas
            $totalLuasLahan = HasilPanen::where('tahun', $tahun)
                ->where('komoditas_id', $komoditasId)
                ->sum('luas_lahan');

            // Total distribusi pupuk per komoditas
            $totalDistribusiUrea = DistribusiPupuk::where('tahun', $tahun)
                ->where('komoditas_id', $komoditasId)
                ->sum('distribusi_urea');

            $totalDistribusiNpk = DistribusiPupuk::where('tahun', $tahun)
                ->where('komoditas_id', $komoditasId)
                ->sum('distribusi_npk');

            // Total alokasi pupuk (semua wilayah)
            $totalAlokasiUrea = AlokasiPupuk::where('tahun', $tahun)->sum('alokasi_urea');
            $totalAlokasiNpk = AlokasiPupuk::where('tahun', $tahun)->sum('alokasi_npk');

            // Normalisasi bobot AHP
            $totalBobot = $request->bobot_luas_lahan + $request->bobot_alokasi_urea + 
                         $request->bobot_distribusi_urea + $request->bobot_alokasi_npk + 
                         $request->bobot_distribusi_npk;

            $bobotNormalized = [
                'luas_lahan' => round($request->bobot_luas_lahan / $totalBobot, 3),
                'alokasi_urea' => round($request->bobot_alokasi_urea / $totalBobot, 3),
                'distribusi_urea' => round($request->bobot_distribusi_urea / $totalBobot, 3),
                'alokasi_npk' => round($request->bobot_alokasi_npk / $totalBobot, 3),
                'distribusi_npk' => round($request->bobot_distribusi_npk / $totalBobot, 3),
            ];

            // Simpan ke tabel AHP
            $ahp = Ahps::updateOrCreate(
                [
                    'tahun' => $tahun,
                    'komoditas_id' => $komoditasId,
                ],
                [
                    'luas_lahan' => $totalLuasLahan,
                    'alokasi_urea' => $totalAlokasiUrea,
                    'distribusi_urea' => $totalDistribusiUrea,
                    'alokasi_npk' => $totalAlokasiNpk,
                    'distribusi_npk' => $totalDistribusiNpk,
                    'bobot_luas_lahan' => $bobotNormalized['luas_lahan'],
                    'bobot_alokasi_urea' => $bobotNormalized['alokasi_urea'],
                    'bobot_distribusi_urea' => $bobotNormalized['distribusi_urea'],
                    'bobot_alokasi_npk' => $bobotNormalized['alokasi_npk'],
                    'bobot_distribusi_npk' => $bobotNormalized['distribusi_npk'],
                    'total' => 1.000,
                ]
            );

            // Ambil data per wilayah untuk TOPSIS
            $wilayahData = $this->getWilayahData($tahun, $komoditasId);

            // Hitung TOPSIS
            if (!empty($wilayahData)) {
                $this->calculateAndSaveTOPSIS($wilayahData, $bobotNormalized, $ahp, $tahun, $komoditasId);
            }

            DB::commit();

            return redirect()->route('admin.ahp-topsis.result', [
                'tahun' => $tahun,
                'komoditas_id' => $komoditasId
            ])->with('success', 'Perhitungan AHP & TOPSIS berhasil!');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal melakukan perhitungan: ' . $e->getMessage());
        }
    }

    private function getWilayahData($tahun, $komoditasId)
    {
        $wilayahIds = HasilPanen::where('tahun', $tahun)
            ->where('komoditas_id', $komoditasId)
            ->pluck('wilayah_id')
            ->unique();

        $data = [];
        foreach ($wilayahIds as $wilayahId) {
            $luasLahan = HasilPanen::where('tahun', $tahun)
                ->where('komoditas_id', $komoditasId)
                ->where('wilayah_id', $wilayahId)
                ->sum('luas_lahan');

            $distribusiUrea = DistribusiPupuk::whereHas('alokasiPupuk', function($query) use ($tahun) {
                    $query->where('tahun', $tahun);
                })
                ->where('wilayah_id', $wilayahId)
                ->sum('distribusi_urea');

            $distribusiNpk = DistribusiPupuk::whereHas('alokasiPupuk', function($query) use ($tahun) {
                    $query->where('tahun', $tahun);
                })
                ->where('wilayah_id', $wilayahId)
                ->sum('distribusi_npk');

            $alokasi = AlokasiPupuk::where('tahun', $tahun)
                ->where('wilayah_id', $wilayahId)
                ->first();

            if ($luasLahan > 0 || $distribusiUrea > 0 || $distribusiNpk > 0) {
                $data[] = [
                    'wilayah_id' => $wilayahId,
                    'luas_lahan' => $luasLahan,
                    'alokasi_urea' => $alokasi->alokasi_urea ?? 0,
                    'distribusi_urea' => $distribusiUrea,
                    'alokasi_npk' => $alokasi->alokasi_npk ?? 0,
                    'distribusi_npk' => $distribusiNpk,
                ];
            }
        }

        return $data;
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
                $weighted[$index][$k . '_weighted'] = $item[$k . '_norm'] * $bobot[$k];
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

        // Hapus data TOPSIS lama untuk tahun dan komoditas yang sama
        Topsis::where('tahun', $tahun)
            ->where('komoditas_id', $komoditasId)
            ->delete();

        // Simpan ke database
        foreach ($preferences as $index => $pref) {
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

            $distribusi = DistribusiPupuk::where('tahun', $tahun)
                ->where('komoditas_id', $komoditasId)
                ->where('wilayah_id', $item->wilayah_id)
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

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Ahps $ahps)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ahps $ahps)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ahps $ahps)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ahps $ahps)
    {
        //
    }
}
