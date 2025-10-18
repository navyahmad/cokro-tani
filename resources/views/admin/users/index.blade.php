@extends('layouts.admin')

@section('page-title', 'Kelola User')

@section('content')

 <div class="bg-gradient-to-r from-emerald-600 to-emerald-700 rounded-xl shadow-lg p-8 mb-8 text-white">
        <h1 class="text-3xl font-bold mb-2">Daftar Admin Wilayah</h1>
        <p class="text-cyan-100">Kelola admin wilayah yang telah melakukan registrasi.</p>
    </div>

<div class="bg-white rounded-xl shadow-lg overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($users as $index => $user)
                <tr>
                    <td class="px-6 py-4 text-sm text-gray-900">{{ $users->firstItem() + $index }}</td>
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $user->name }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $user->email }}</td>
                    <td class="px-6 py-4 text-sm">
                        @if($user->is_approved)
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">Disetujui</span>
                        @else
                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-semibold">Menunggu</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        @if(!$user->is_approved)
                        <button 
                            onclick="confirmApprove({{ $user->id }}, '{{ $user->name }}', '{{ $user->email }}')" 
                            class="text-green-600 hover:text-green-900 mr-3">
                            Approve
                        </button>
                        @endif
                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">Belum ada admin wilayah</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="px-6 py-4 bg-gray-50">
        {{ $users->links() }}
    </div>
</div>

{{-- SweetAlert2 --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function confirmApprove(id, name, email) {
    Swal.fire({
        title: 'Setujui Admin Wilayah Ini?',
        html: `
            <div class="text-left text-gray-700">
                <p><b>Nama:</b> ${name}</p>
                <p><b>Email:</b> ${email}</p>
                <p class="mt-2 text-sm text-gray-500">Pastikan data sudah benar sebelum menyetujui akun ini.</p>
            </div>
        `,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#16a34a',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Setujui',
        cancelButtonText: 'Batal',
        background: '#fefefe',
        customClass: {
            popup: 'rounded-2xl shadow-lg'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            approveUser(id);
        }
    });
}

function approveUser(id) {
    fetch(`/admin/users/${id}/approve`, {
        method: 'PATCH',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                title: 'Berhasil Disetujui!',
                text: 'Admin wilayah ini kini dapat login ke sistem.',
                icon: 'success',
                showConfirmButton: false,
                timer: 1800,
                background: '#f0fff4',
                color: '#22543d',
                iconColor: '#48bb78'
            }).then(() => {
                location.reload();
            });
        } else {
            Swal.fire({
                title: 'Gagal!',
                text: data.message || 'Terjadi kesalahan.',
                icon: 'error',
                confirmButtonText: 'Tutup'
            });
        }
    })
    .catch(error => {
        console.error(error);
        Swal.fire({
            title: 'Error!',
            text: 'Terjadi kesalahan pada server.',
            icon: 'error'
        });
    });
}
</script>
@endsection