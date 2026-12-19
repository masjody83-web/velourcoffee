@extends('layouts.admin')

@section('title', 'Kelola Staf — Velour Coffee')
@section('heading', 'Kelola Akun Admin & Kasir')

@section('content')
<div class="grid md:grid-cols-12 gap-6 lg:gap-8 items-start">
    <div class="md:col-span-5 lg:col-span-4 bg-white rounded-2xl border border-[#E2D3BF]/70 p-6 shadow-sm">
        <h2 class="font-serif text-lg font-bold text-[#261710] mb-4">Tambah Akun Staf</h2>
        <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-[#4F3326] mb-1">Nama Lengkap</label>
                <input type="text" name="name" required class="w-full rounded-xl border border-[#E2D3BF] px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#4F3326] mb-1">Email</label>
                <input type="email" name="email" required class="w-full rounded-xl border border-[#E2D3BF] px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#4F3326] mb-1">Peran (Role)</label>
                <select name="role" class="w-full rounded-xl border border-[#E2D3BF] px-3.5 py-2.5 text-sm">
                    <option value="kasir">Kasir</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#4F3326] mb-1">Password</label>
                <input type="password" name="password" required minlength="6" class="w-full rounded-xl border border-[#E2D3BF] px-3.5 py-2.5 text-sm">
            </div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-[#261710] hover:bg-[#382319] text-white text-sm font-semibold cursor-pointer">
                Buat Akun Staf
            </button>
        </form>
    </div>

    <div class="md:col-span-7 lg:col-span-8 bg-white rounded-2xl border border-[#E2D3BF]/70 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-[#E2D3BF]/70">
            <h2 class="font-serif text-lg font-bold text-[#261710]">Daftar Staf ({{ $users->count() }})</h2>
        </div>
        <div class="divide-y divide-[#E2D3BF]/50">
            @foreach ($users as $user)
                <div class="p-4 flex items-center justify-between gap-4">
                    <div>
                        <div class="font-bold text-[#261710]">{{ $user->name }}</div>
                        <div class="text-xs text-[#4F3326]/70">{{ $user->email }}</div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold uppercase {{ $user->role === 'admin' ? 'bg-[#261710] text-[#E6C594]' : 'bg-[#C48B52]/20 text-[#8F5A27]' }}">
                            {{ $user->role }}
                        </span>
                        @if ($user->id !== auth()->id())
                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Hapus akun ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-50 text-red-700 text-xs font-semibold cursor-pointer">Hapus</button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
