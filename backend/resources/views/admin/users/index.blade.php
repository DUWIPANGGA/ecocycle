@extends('admin.layouts.app')

@section('title', 'Manajemen Pengguna')

@section('content')
    <form method="GET" class="mb-4 flex flex-wrap items-center gap-2">
        <input name="q" value="{{ request('q') }}" placeholder="Cari nama atau email..."
               class="w-64 rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <select name="role" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">Semua peran</option>
            <option value="admin" @selected(request('role') === 'admin')>Admin</option>
            <option value="user" @selected(request('role') === 'user')>Pengguna</option>
        </select>
        <button class="rounded-lg bg-eco-600 px-4 py-2 text-sm font-medium text-white hover:bg-eco-700">Filter</button>
    </form>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Scan</th>
                        <th class="px-4 py-3">Peran</th>
                        <th class="px-4 py-3">Bergabung</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($users as $user)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 font-medium">{{ $user->name }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $user->email }}</td>
                            <td class="px-4 py-3">{{ $user->scans_count }}</td>
                            <td class="px-4 py-3">
                                <form method="POST" action="{{ route('admin.users.update', $user) }}" class="inline-flex items-center gap-2">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="is_admin" value="{{ $user->is_admin ? 0 : 1 }}">
                                    <button class="rounded-full px-2.5 py-0.5 text-xs font-medium {{ $user->is_admin ? 'bg-eco-100 text-eco-700' : 'bg-slate-100 text-slate-600' }}">
                                        {{ $user->is_admin ? 'Admin' : 'Pengguna' }} · ubah
                                    </button>
                                </form>
                            </td>
                            <td class="px-4 py-3 text-slate-500">{{ $user->created_at?->format('d M Y') }}</td>
                            <td class="px-4 py-3 text-right">
                                @if ($user->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Hapus pengguna ini beserta seluruh data scan?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-xs font-medium text-red-600 hover:underline">Hapus</button>
                                    </form>
                                @else
                                    <span class="text-xs text-slate-400">Akun Anda</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-slate-400">Tidak ada pengguna.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-4 py-3">{{ $users->links() }}</div>
    </div>
@endsection
