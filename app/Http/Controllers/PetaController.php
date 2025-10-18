<?php

namespace App\Http\Controllers;

use App\Models\Wilayah;
use App\Models\HasilPanen;
use App\Models\Komoditas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PetaController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Default: tampilan umum Jawa Timur
        $latitude = -7.5;
        $longitude = 112.5;
        $zoom = 8;

        // Jika yang login admin_wilayah dan sudah punya data wilayah
        if ($user && $user->role === 'admin_wilayah' && $user->wilayah) {
            $latitude = $user->wilayah->latitude;
            $longitude = $user->wilayah->longitude;
            $zoom = 12; // zoom in ke wilayah
        }

        return view('peta.index', compact('latitude', 'longitude', 'zoom'));
    }

    public function search(Request $request)
    {
        $komoditas = $request->input('komoditas');
        $tahun = $request->input('tahun', date('Y'));

        // Ambil data hasil panen berdasarkan komoditas dan tahun
        $hasilPanen = HasilPanen::with(['wilayah', 'komoditas'])
            ->whereHas('komoditas', function($query) use ($komoditas) {
                $query->where('nama_komoditas', 'like', '%' . $komoditas . '%');
            })
            ->where('tahun', $tahun)
            ->get();

        // Group by wilayah dan sum hasil panen
        $wilayahData = [];
        foreach ($hasilPanen as $data) {
            $wilayahId = $data->wilayah_id;
            
            if (!isset($wilayahData[$wilayahId])) {
                $wilayahData[$wilayahId] = [
                    'id' => $data->wilayah->id,
                    'nama_kabupaten' => $data->wilayah->nama_kabupaten,
                    'latitude' => $data->wilayah->latitude,
                    'longitude' => $data->wilayah->longitude,
                    'komoditas' => $data->komoditas->nama_komoditas,
                    'produksi_ton' => 0,
                    'luas_lahan' => 0
                ];
            }
            
            $wilayahData[$wilayahId]['produksi_ton'] += $data->hasil_panen;
            $wilayahData[$wilayahId]['luas_lahan'] += $data->luas_lahan;
        }

        // Convert to array and sort by produksi_ton descending
        $result = array_values($wilayahData);
        usort($result, function($a, $b) {
            return $b['produksi_ton'] <=> $a['produksi_ton'];
        });

        return response()->json($result);
    }
}
