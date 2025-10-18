<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AdminUserController extends Controller
{
    public function index()
    {
        // FILTER: Hanya ambil user dengan role 'admin_wilayah' saja
        $users = User::where('role', 'admin_wilayah')
                    ->latest()
                    ->paginate(10);
                    
        return view('admin.users.index', compact('users'));
    }

    public function approve($id)
    {
        $user = User::findOrFail($id);
        
        // Validasi: Pastikan hanya admin_wilayah yang bisa di-approve
        if ($user->role !== 'admin_wilayah') {
            return response()->json([
                'success' => false,
                'message' => 'Hanya admin wilayah yang dapat disetujui.'
            ], 403);
        }

        $user->is_approved = true;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Admin wilayah berhasil disetujui dan kini dapat login.'
        ]);
    }

    public function destroy(User $user)
    {
        // Validasi: Pastikan hanya admin_wilayah yang bisa dihapus
        if ($user->role !== 'admin_wilayah') {
            return redirect()->route('admin.users.index')
                           ->with('error', 'Hanya admin wilayah yang dapat dihapus.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
                       ->with('success', 'Admin wilayah berhasil dihapus.');
    }
}