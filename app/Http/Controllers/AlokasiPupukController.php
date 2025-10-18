<?php

namespace App\Http\Controllers;

use App\Models\Wilayah;
use App\Models\AlokasiPupuk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AlokasiPupukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $alokasi = AlokasiPupuk::with('wilayah')
            ->orderBy('tahun', 'desc')
            ->orderBy('wilayah_id')
            ->paginate(10);

        return view('admin.alokasi-pupuk.index', compact('alokasi'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $wilayahList = Wilayah::orderBy('nama_kabupaten')->get();
        $tahunList = ['2023', '2024', '2025'];

        return view('admin.alokasi-pupuk.create', compact('wilayahList', 'tahunList'));
    
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tahun' => 'required|in:2023,2024,2025',
            'wilayah_id' => 'required|exists:wilayah,id',
            'alokasi_urea' => 'required|numeric|min:0',
            'alokasi_npk' => 'required|numeric|min:0',
        ]);

        try {
            AlokasiPupuk::updateOrCreate(
                [
                    'wilayah_id' => $request->wilayah_id,
                    'tahun' => $request->tahun,
                ],
                [
                    'alokasi_urea' => $request->alokasi_urea,
                    'alokasi_npk' => $request->alokasi_npk,
                ]
            );

            return redirect()->route('admin.alokasi-pupuk.index')
                ->with('success', 'Alokasi pupuk berhasil disimpan!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(AlokasiPupuk $alokasiPupuk)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $alokasi = AlokasiPupuk::findOrFail($id);
        $wilayahList = Wilayah::orderBy('nama_kabupaten')->get();
        $tahunList = ['2023', '2024', '2025'];

        return view('admin.alokasi-pupuk.edit', compact('alokasi', 'wilayahList', 'tahunList'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
         $request->validate([
            'tahun' => 'required|in:2023,2024,2025',
            'wilayah_id' => 'required|exists:wilayah,id',
            'alokasi_urea' => 'required|numeric|min:0',
            'alokasi_npk' => 'required|numeric|min:0',
        ]);

        try {
            $alokasi = AlokasiPupuk::findOrFail($id);
            $alokasi->update($request->all());

            return redirect()->route('admin.alokasi-pupuk.index')
                ->with('success', 'Alokasi pupuk berhasil diupdate!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengupdate data: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
         try {
            $alokasi = AlokasiPupuk::findOrFail($id);
            $alokasi->delete();

            return redirect()->route('admin.alokasi-pupuk.index')
                ->with('success', 'Alokasi pupuk berhasil dihapus!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }

    public function bulkCreate()
    {
        $wilayahList = Wilayah::orderBy('nama_kabupaten')->get();
        $tahunList = ['2023', '2024', '2025'];

        return view('admin.alokasi-pupuk.bulk-create', compact('wilayahList', 'tahunList'));
    }

    public function bulkStore(Request $request)
    {
        $request->validate([
            'tahun' => 'required|in:2023,2024,2025',
            'alokasi' => 'required|array',
            'alokasi.*.wilayah_id' => 'required|exists:wilayah,id',
            'alokasi.*.alokasi_urea' => 'required|numeric|min:0',
            'alokasi.*.alokasi_npk' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            foreach ($request->alokasi as $data) {
                AlokasiPupuk::updateOrCreate(
                    [
                        'wilayah_id' => $data['wilayah_id'],
                        'tahun' => $request->tahun,
                    ],
                    [
                        'alokasi_urea' => $data['alokasi_urea'],
                        'alokasi_npk' => $data['alokasi_npk'],
                    ]
                );
            }

            DB::commit();
            return redirect()->route('admin.alokasi-pupuk.index')
                ->with('success', 'Alokasi pupuk untuk semua wilayah berhasil disimpan!');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }
}
