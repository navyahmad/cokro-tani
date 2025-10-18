<?php

namespace App\Http\Controllers;

use App\Models\HasilPanen;
use App\Models\DistribusiPupuk;
use App\Models\AlokasiPupuk;
use App\Models\Komoditas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class HasilPanenController extends Controller
{
    public function index()
{
    $user = Auth::user();
    $wilayahId = $user->wilayah_id;

    // Get tahun yang sudah terinput untuk hasil panen
    $tahunTerinputPanen = HasilPanen::where('wilayah_id', $wilayahId)
        ->distinct()
        ->pluck('tahun')
        ->toArray();

    // Get tahun dari alokasi pupuk yang tersedia untuk wilayah ini
    $tahunTersediaAlokasi = AlokasiPupuk::where('wilayah_id', $wilayahId)
        ->distinct()
        ->pluck('tahun')
        ->toArray();

    // Get tahun yang sudah terinput untuk distribusi pupuk (via JOIN)
    $tahunTerinputPupuk = DistribusiPupuk::join('alokasi_pupuks', 'distribusi_pupuks.alokasi_pupuk_id', '=', 'alokasi_pupuks.id')
        ->where('distribusi_pupuks.wilayah_id', $wilayahId)
        ->distinct()
        ->pluck('alokasi_pupuks.tahun')
        ->toArray();

    $komoditas = Komoditas::all();

    return view('komoditas.index', compact(
        'komoditas',
        'tahunTerinputPanen',
        'tahunTerinputPupuk',
        'tahunTersediaAlokasi'
    ));
}

    public function simpanPanen(Request $request)
    {
        try {
            Log::info('Data received for panen:', $request->all());

            $request->validate([
                'tahun_panen' => 'required|in:2023,2024,2025',
                'padi_luas_lahan' => 'required|numeric|min:0',
                'padi_hasil_panen' => 'required|numeric|min:0',
                'jagung_luas_lahan' => 'required|numeric|min:0',
                'jagung_hasil_panen' => 'required|numeric|min:0',
                'kedelai_luas_lahan' => 'required|numeric|min:0',
                'kedelai_hasil_panen' => 'required|numeric|min:0',
            ]);

            $user = Auth::user();
            $wilayahId = $user->wilayah_id;
            $tahun = $request->tahun_panen;

            // Cek apakah data sudah ada untuk tahun ini
            $existingData = HasilPanen::where('wilayah_id', $wilayahId)
                ->where('tahun', $tahun)
                ->first();

            if ($existingData) {
                // Simpan data sementara untuk update
                session([
                    'panen_data' => $request->all(),
                    'panen_tahun' => $tahun
                ]);

                return response()->json([
                    'status' => 'confirm',
                    'message' => 'Data hasil panen untuk tahun ' . $tahun . ' sudah ada. Apakah Anda ingin memperbarui data?'
                ]);
            }

            // Simpan data baru
            DB::beginTransaction();

            try {
                // Padi
                HasilPanen::create([
                    'wilayah_id' => $wilayahId,
                    'komoditas_id' => 1, // Padi
                    'tahun' => $tahun,
                    'luas_lahan' => $request->padi_luas_lahan,
                    'hasil_panen' => $request->padi_hasil_panen,
                ]);

                // Jagung
                HasilPanen::create([
                    'wilayah_id' => $wilayahId,
                    'komoditas_id' => 2, // Jagung
                    'tahun' => $tahun,
                    'luas_lahan' => $request->jagung_luas_lahan,
                    'hasil_panen' => $request->jagung_hasil_panen,
                ]);

                // Kedelai
                HasilPanen::create([
                    'wilayah_id' => $wilayahId,
                    'komoditas_id' => 3, // Kedelai
                    'tahun' => $tahun,
                    'luas_lahan' => $request->kedelai_luas_lahan,
                    'hasil_panen' => $request->kedelai_hasil_panen,
                ]);

                DB::commit();

                Log::info('Data panen berhasil disimpan untuk wilayah: ' . $wilayahId . ', tahun: ' . $tahun);

                return response()->json([
                    'status' => 'success',
                    'message' => 'Data hasil panen berhasil disimpan!'
                ]);
            } catch (\Exception $e) {
                DB::rollback();
                throw $e;
            }
        } catch (\Exception $e) {
            Log::error('Error saving panen data: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function prosesUpdatePanen(Request $request)
    {
        try {
            $user = Auth::user();
            $wilayahId = $user->wilayah_id;

            $panenData = session('panen_data');
            $tahun = session('panen_tahun');

            if (!$panenData || !$tahun) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Data tidak ditemukan untuk diperbarui'
                ], 400);
            }

            DB::beginTransaction();

            try {
                // Hapus data lama
                HasilPanen::where('wilayah_id', $wilayahId)
                    ->where('tahun', $tahun)
                    ->delete();

                // Simpan data baru
                HasilPanen::create([
                    'wilayah_id' => $wilayahId,
                    'komoditas_id' => 1, // Padi
                    'tahun' => $tahun,
                    'luas_lahan' => $panenData['padi_luas_lahan'],
                    'hasil_panen' => $panenData['padi_hasil_panen'],
                ]);

                HasilPanen::create([
                    'wilayah_id' => $wilayahId,
                    'komoditas_id' => 2, // Jagung
                    'tahun' => $tahun,
                    'luas_lahan' => $panenData['jagung_luas_lahan'],
                    'hasil_panen' => $panenData['jagung_hasil_panen'],
                ]);

                HasilPanen::create([
                    'wilayah_id' => $wilayahId,
                    'komoditas_id' => 3, // Kedelai
                    'tahun' => $tahun,
                    'luas_lahan' => $panenData['kedelai_luas_lahan'],
                    'hasil_panen' => $panenData['kedelai_hasil_panen'],
                ]);

                DB::commit();

                Log::info('Data panen berhasil diupdate untuk wilayah: ' . $wilayahId . ', tahun: ' . $tahun);

                // Hapus session data
                session()->forget(['panen_data', 'panen_tahun']);

                return response()->json([
                    'status' => 'success',
                    'message' => 'Data hasil panen berhasil diperbarui!'
                ]);
            } catch (\Exception $e) {
                DB::rollback();
                throw $e;
            }
        } catch (\Exception $e) {
            Log::error('Error updating panen data: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function batalkanUpdatePanen(Request $request)
    {
        session()->forget(['panen_data', 'panen_tahun']);

        return response()->json([
            'status' => 'info',
            'message' => 'Pembaruan data dibatalkan'
        ]);
    }

    public function simpanPupuk(Request $request)
{
    try {
        Log::info('Data received for pupuk:', $request->all());

        $request->validate([
            'tahun_pupuk' => 'required|in:2023,2024,2025',
            'total_urea' => 'required|numeric|min:0',
            'total_npk' => 'required|numeric|min:0',
        ]);

        $user = Auth::user();
        $wilayahId = $user->wilayah_id;
        $tahun = $request->tahun_pupuk;

        // Cek apakah ada alokasi pupuk untuk wilayah dan tahun ini
        $alokasiPupuk = AlokasiPupuk::where('wilayah_id', $wilayahId)
            ->where('tahun', $tahun)
            ->first();

        if (!$alokasiPupuk) {
            return response()->json([
                'status' => 'error',
                'message' => 'Tidak dapat menginput distribusi pupuk. Admin provinsi belum mengalokasikan pupuk untuk wilayah Anda pada tahun ' . $tahun . '.'
            ], 400);
        }

        // Validasi: Cek apakah distribusi melebihi alokasi
        if ($request->total_urea > $alokasiPupuk->alokasi_urea) {
            return response()->json([
                'status' => 'error',
                'message' => 'Distribusi Urea (' . $request->total_urea . ' ton) melebihi alokasi yang tersedia (' . $alokasiPupuk->alokasi_urea . ' ton).'
            ], 400);
        }

        if ($request->total_npk > $alokasiPupuk->alokasi_npk) {
            return response()->json([
                'status' => 'error',
                'message' => 'Distribusi NPK (' . $request->total_npk . ' ton) melebihi alokasi yang tersedia (' . $alokasiPupuk->alokasi_npk . ' ton).'
            ], 400);
        }

        // Cek apakah data sudah ada (berdasarkan alokasi_pupuk_id)
        $existingData = DistribusiPupuk::where('wilayah_id', $wilayahId)
            ->where('alokasi_pupuk_id', $alokasiPupuk->id)
            ->first();

        if ($existingData) {
            session([
                'pupuk_data' => $request->all(),
                'alokasi_pupuk_id' => $alokasiPupuk->id
            ]);

            return response()->json([
                'status' => 'confirm',
                'message' => 'Data distribusi pupuk untuk tahun ' . $tahun . ' sudah ada. Apakah Anda ingin memperbarui data?'
            ]);
        }

        // Simpan data baru
        DistribusiPupuk::create([
            'wilayah_id' => $wilayahId,
            'alokasi_pupuk_id' => $alokasiPupuk->id,
            'distribusi_urea' => $request->total_urea,
            'distribusi_npk' => $request->total_npk,
        ]);

        Log::info('Data pupuk berhasil disimpan untuk wilayah: ' . $wilayahId . ', tahun: ' . $tahun);

        return response()->json([
            'status' => 'success',
            'message' => 'Data distribusi pupuk berhasil disimpan!'
        ]);
    } catch (\Exception $e) {
        Log::error('Error saving pupuk data: ' . $e->getMessage());
        Log::error('Stack trace: ' . $e->getTraceAsString());
        return response()->json([
            'status' => 'error',
            'message' => 'Terjadi kesalahan: ' . $e->getMessage()
        ], 500);
    }
}

    public function prosesUpdatePupuk(Request $request)
{
    try {
        $user = Auth::user();
        $wilayahId = $user->wilayah_id;

        $pupukData = session('pupuk_data');
        $alokasiPupukId = session('alokasi_pupuk_id');

        if (!$pupukData || !$alokasiPupukId) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data tidak ditemukan untuk diperbarui'
            ], 400);
        }

        // Validasi ulang alokasi
        $alokasiPupuk = AlokasiPupuk::find($alokasiPupukId);
        
        if (!$alokasiPupuk) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data alokasi pupuk tidak ditemukan'
            ], 400);
        }

        // Validasi jumlah distribusi
        if ($pupukData['total_urea'] > $alokasiPupuk->alokasi_urea) {
            return response()->json([
                'status' => 'error',
                'message' => 'Distribusi Urea melebihi alokasi yang tersedia.'
            ], 400);
        }

        if ($pupukData['total_npk'] > $alokasiPupuk->alokasi_npk) {
            return response()->json([
                'status' => 'error',
                'message' => 'Distribusi NPK melebihi alokasi yang tersedia.'
            ], 400);
        }

        // Update data
        DistribusiPupuk::updateOrCreate(
            [
                'wilayah_id' => $wilayahId,
                'alokasi_pupuk_id' => $alokasiPupukId
            ],
            [
                'distribusi_urea' => $pupukData['total_urea'],
                'distribusi_npk' => $pupukData['total_npk'],
            ]
        );

        Log::info('Data pupuk berhasil diupdate untuk alokasi_pupuk_id: ' . $alokasiPupukId);

        // Hapus session data
        session()->forget(['pupuk_data', 'alokasi_pupuk_id']);

        return response()->json([
            'status' => 'success',
            'message' => 'Data distribusi pupuk berhasil diperbarui!'
        ]);
    } catch (\Exception $e) {
        Log::error('Error updating pupuk data: ' . $e->getMessage());
        return response()->json([
            'status' => 'error',
            'message' => 'Terjadi kesalahan: ' . $e->getMessage()
        ], 500);
    }
}

    public function batalkanUpdatePupuk(Request $request)
{
    // Hapus session yang relevan (tanpa pupuk_tahun)
    session()->forget(['pupuk_data', 'alokasi_pupuk_id']);

    return response()->json([
        'status' => 'info',
        'message' => 'Pembaruan data dibatalkan'
    ]);
}

    public function exportExcel(Request $request)
    {
        try {
            $user = Auth::user();
            $wilayahId = $user->wilayah_id;
            $wilayahNama = $user->wilayah->nama_kabupaten ?? 'Tidak Diketahui';
            $tahun = $request->get('tahun', 'all');

            // Query data berdasarkan tahun
            $hasilPanenQuery = HasilPanen::where('wilayah_id', $wilayahId)
                ->with(['komoditas', 'wilayah']);

            $distribusiPupukQuery = DistribusiPupuk::where('wilayah_id', $wilayahId)
                ->with(['wilayah', 'alokasiPupuk']);

            if ($tahun !== 'all') {
                $hasilPanenQuery->where('tahun', $tahun);
                $distribusiPupukQuery->whereHas('alokasiPupuk', function($query) use ($tahun) {
                    $query->where('tahun', $tahun);
                });
            }

            $hasilPanenData = $hasilPanenQuery->get();
            $distribusiPupukData = $distribusiPupukQuery->get();

            // Generate filename
            $filename = 'Data_Komoditas_' . str_replace(' ', '_', $wilayahNama) . '_' . ($tahun === 'all' ? 'Semua_Tahun' : $tahun) . '_' . date('Y-m-d') . '.csv';

            // Set headers untuk download CSV
            $headers = [
                'Content-Type' => 'text/csv; charset=utf-8',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                'Cache-Control' => 'no-cache, must-revalidate',
                'Expires' => 'Sat, 26 Jul 1997 05:00:00 GMT'
            ];

            $callback = function () use ($hasilPanenData, $distribusiPupukData, $wilayahNama, $tahun) {
                $file = fopen('php://output', 'w');

                // BOM untuk UTF-8 (agar Excel bisa membaca karakter Indonesia dengan benar)
                fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

                // Header utama
                fputcsv($file, ['DATA HASIL PANEN & DISTRIBUSI PUPUK']);
                fputcsv($file, ['Wilayah: ' . $wilayahNama]);
                fputcsv($file, ['Tahun: ' . ($tahun === 'all' ? 'Semua Tahun' : $tahun)]);
                fputcsv($file, ['Tanggal Export: ' . date('d-m-Y H:i:s')]);
                fputcsv($file, []); // Baris kosong

                // Header data hasil panen
                fputcsv($file, ['DATA HASIL PANEN']);
                fputcsv($file, ['No', 'Tahun', 'Komoditas', 'Luas Lahan (Hektar)', 'Hasil Panen (Ton)']);

                // Data hasil panen
                $no = 1;
                foreach ($hasilPanenData as $data) {
                    fputcsv($file, [
                        $no,
                        $data->tahun,
                        $data->komoditas->nama_komoditas ?? 'Tidak Diketahui',
                        number_format($data->luas_lahan, 2),
                        number_format($data->hasil_panen, 2)
                    ]);
                    $no++;
                }

                fputcsv($file, []); // Baris kosong

                // Header data distribusi pupuk
                fputcsv($file, ['DATA DISTRIBUSI PUPUK']);
                fputcsv($file, ['No', 'Tahun', 'Distribusi Urea (Ton)', 'Distribusi NPK (Ton)']);

                // Data distribusi pupuk
                $no = 1;
                foreach ($distribusiPupukData as $data) {
                    fputcsv($file, [
                        $no,
                        $data->alokasiPupuk->tahun ?? 'Tidak Diketahui',
                        number_format($data->distribusi_urea, 2),
                        number_format($data->distribusi_npk, 2)
                    ]);
                    $no++;
                }

                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        } catch (\Exception $e) {
            Log::error('Error exporting data: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat export data: ' . $e->getMessage()
            ], 500);
        }
    }
}
