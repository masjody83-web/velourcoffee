@extends('layouts.admin')

@section('title', 'Kelola Menu — Velour Coffee')
@section('heading', 'Kelola Menu')

@section('content')
<div class="grid md:grid-cols-12 gap-6 lg:gap-8 items-start">
    {{-- Form Tambah Menu --}}
    <div class="md:col-span-5 lg:col-span-4 bg-white rounded-2xl border border-[#E2D3BF]/70 p-6 shadow-sm">
        <h2 class="font-serif text-lg font-bold text-[#261710] mb-4">Tambah Menu Baru</h2>
        <form method="POST" action="{{ route('admin.menus.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-[#4F3326] mb-1">Kategori</label>
                <select name="category_id" required class="w-full rounded-xl border border-[#E2D3BF] px-3.5 py-2.5 text-sm">
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#4F3326] mb-1">Nama Menu</label>
                <input type="text" name="name" required placeholder="Contoh: Hazelnut Latte" class="w-full rounded-xl border border-[#E2D3BF] px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#4F3326] mb-1">Harga (Rp)</label>
                <input type="number" name="price" required min="1000" placeholder="35000" class="w-full rounded-xl border border-[#E2D3BF] px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#4F3326] mb-1">Deskripsi</label>
                <textarea name="description" rows="2" placeholder="Deskripsi singkat menu..." class="w-full rounded-xl border border-[#E2D3BF] px-3.5 py-2.5 text-sm"></textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#4F3326] mb-1">Foto Menu (Opsional)</label>
                <input type="file" name="image" accept="image/*" class="w-full text-xs">
            </div>
            <div class="flex items-center gap-4 text-xs">
                <label class="inline-flex items-center gap-2">
                    <input type="checkbox" name="is_available" value="1" checked class="rounded text-[#C48B52]">
                    Tersedia
                </label>
                <label class="inline-flex items-center gap-2">
                    <input type="checkbox" name="is_featured" value="1" class="rounded text-[#C48B52]">
                    Menu Favorit
                </label>
            </div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-[#261710] hover:bg-[#382319] text-white text-sm font-semibold cursor-pointer">
                Simpan Menu
            </button>
        </form>
    </div>

    {{-- Daftar Menu --}}
    <div class="md:col-span-7 lg:col-span-8 bg-white rounded-2xl border border-[#E2D3BF]/70 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-[#E2D3BF]/70">
            <h2 class="font-serif text-lg font-bold text-[#261710]">Daftar Menu ({{ $menus->count() }})</h2>
        </div>
        <div class="divide-y divide-[#E2D3BF]/50">
            @foreach ($menus as $menu)
                <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <img src="{{ asset($menu->image ?? 'images/menu/latte.jpg') }}" class="w-14 h-14 rounded-xl object-cover">
                        <div>
                            <div class="font-bold text-[#261710]">{{ $menu->name }}
                                <span class="text-xs font-normal text-[#C48B52] ml-1">({{ $menu->category->name }})</span>
                            </div>
                            <div class="text-sm font-semibold text-[#4F3326]">{{ $menu->formatted_price }}</div>
                            <div class="text-xs text-[#4F3326]/70">{{ $menu->description }}</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $menu->is_available ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600' }}">
                            {{ $menu->is_available ? 'Tersedia' : 'Habis' }}
                        </span>
                        <form method="POST" action="{{ route('admin.menus.destroy', $menu) }}" onsubmit="return confirm('Hapus menu ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-700 text-xs font-semibold cursor-pointer">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
