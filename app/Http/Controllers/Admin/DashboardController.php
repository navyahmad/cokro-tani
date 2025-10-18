<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\HasilPanen;
use App\Models\DistribusiPupuk;
use App\Models\AlokasiPupuk;
use App\Models\Ahp;
use App\Models\Ahps;
use App\Models\Wilayah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Response;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if ($user->role === 'admin_provinsi') {
            return $this->dashboardProvinsi();
        } else {
            return $this->dashboardWilayah();
        }
    }
    
    private function dashboardProvinsi()
    {
        $totalBlogs = Blog::count();
        $totalWilayah = Wilayah::count();
        
        // Total wilayah yang sudah input data
        $totalWilayahAktif = HasilPanen::distinct('wilayah_id')->count('wilayah_id');
        
        // Total alokasi pupuk
        $totalAlokasi = AlokasiPupuk::count();
        
        // Total perhitungan AHP
        $totalAhp = Ahps::count();
        
        // Data terbaru
        $recentAlokasi = AlokasiPupuk::with('wilayah')
            ->latest()
            ->take(5)
            ->get();
        
        return view('admin.dashboard-provinsi', compact(
            'totalBlogs', 
            'totalWilayah',
            'totalWilayahAktif',
            'totalAlokasi',
            'totalAhp',
            'recentAlokasi'
        ));
    }
    
    private function dashboardWilayah()
    {
        $user = Auth::user();
        
        // Total data panen per tahun
        $totalDataPanen = HasilPanen::where('wilayah_id', $user->wilayah_id)->count();
        
        // Total data distribusi pupuk
        $totalDataPupuk = DistribusiPupuk::where('wilayah_id', $user->wilayah_id)->count();
        
        // Data terbaru tahun ini
        $tahunIni = date('Y');
        $dataTahunIni = HasilPanen::where('wilayah_id', $user->wilayah_id)
            ->where('tahun', $tahunIni)
            ->with('komoditas')
            ->get();
        
        // Total hasil panen tahun ini
        $totalHasilPanen = $dataTahunIni->sum('hasil_panen');
        
        return view('admin.dashboard-wilayah', compact(
            'totalDataPanen',
            'totalDataPupuk',
            'dataTahunIni',
            'totalHasilPanen',
            'tahunIni'
        ));
    }

    public function exportCsv(Request $request)
    {
        $tahun = $request->get('tahun', date('Y'));
        
        // Ambil semua wilayah
        $wilayahs = Wilayah::all();
        
        $csvData = [];
        $csvData[] = [
            'No',
            'Wilayah',
            'Tahun',
            'Total Panen (ton)',
            'Luas Lahan (ha)',
            'Distribusi Urea (ton)',
            'Distribusi NPK (ton)',
            'Alokasi Urea (ton)',
            'Alokasi NPK (ton)',
            'Sisa Urea (ton)',
            'Sisa NPK (ton)'
        ];
        
        $no = 1;
        foreach ($wilayahs as $wilayah) {
            // Total panen dan luas lahan
            $hasilPanen = HasilPanen::where('wilayah_id', $wilayah->id)
                ->where('tahun', $tahun)
                ->get();
            
            $totalPanen = $hasilPanen->sum('hasil_panen');
            $totalLuasLahan = $hasilPanen->sum('luas_lahan');
            
            // Distribusi pupuk - langsung dari tabel distribusi_pupuks
            $distribusiPupuk = DistribusiPupuk::where('wilayah_id', $wilayah->id)
                ->whereHas('alokasiPupuk', function($query) use ($tahun) {
                    $query->where('tahun', $tahun);
                })
                ->get();
            
            $totalDistribusiUrea = $distribusiPupuk->sum('distribusi_urea');
            $totalDistribusiNpk = $distribusiPupuk->sum('distribusi_npk');
            
            // Alokasi pupuk
            $alokasiPupuk = AlokasiPupuk::where('wilayah_id', $wilayah->id)
                ->where('tahun', $tahun)
                ->get();
            
            $totalAlokasiUrea = $alokasiPupuk->sum('alokasi_urea');
            $totalAlokasiNpk = $alokasiPupuk->sum('alokasi_npk');
            
            // Hitung sisa (Alokasi - Distribusi)
            $sisaUrea = $totalAlokasiUrea - $totalDistribusiUrea;
            $sisaNpk = $totalAlokasiNpk - $totalDistribusiNpk;
            
            $csvData[] = [
                $no++,
                $wilayah->nama_kabupaten,
                $tahun,
                number_format($totalPanen, 2),
                number_format($totalLuasLahan, 2),
                number_format($totalDistribusiUrea, 2),
                number_format($totalDistribusiNpk, 2),
                number_format($totalAlokasiUrea, 2),
                number_format($totalAlokasiNpk, 2),
                number_format($sisaUrea, 2),
                number_format($sisaNpk, 2)
            ];
        }
        
        $filename = "data_wilayah_{$tahun}_" . date('Y-m-d_H-i-s') . ".csv";
        
        $callback = function() use ($csvData) {
            $file = fopen('php://output', 'w');
            
            // Add BOM for UTF-8
            fputs($file, "\xEF\xBB\xBF");
            
            foreach ($csvData as $row) {
                fputcsv($file, $row);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
}