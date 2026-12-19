@extends('layouts.admin')

@section('title', 'Kritik & Saran — Velour Coffee')
@section('heading', 'Kritik & Saran Pelanggan')

@section('content')
<div class="space-y-4">
    @forelse ($feedbacks as $fb)
        <div class="bg-white rounded-2xl border border-[#E2D3BF]/70 p-6 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-3 mb-1">
                    <span class="font-serif font-bold text-lg text-[#261710]">{{ $fb->name }}</span>
                    <span class="text-xs text-[#4F3326]/65">{{ $fb->email }}</span>
                    <span class="text-xs text-[#C48B52] font-semibold">★ {{ $fb->rating }}/5</span>
                </div>
                <p class="text-sm text-[#4F3326]/85 italic">"{{ $fb->message }}"</p>
                <div class="text-[11px] text-[#4F3326]/55 mt-2">{{ $fb->created_at->format('d M Y, H:i') }}</div>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <form method="POST" action="{{ route('admin.feedbacks.toggle', $fb) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="px-4 py-2 rounded-xl text-xs font-semibold cursor-pointer {{ $fb->is_published ? 'bg-emerald-100 text-emerald-800' : 'bg-[#F7F1E8] text-[#261710] border border-[#E2D3BF]' }}">
                        {{ $fb->is_published ? 'Ditampilkan di Web' : 'Tampilkan Testimoni' }}
                    </button>
                </form>
                <form method="POST" action="{{ route('admin.feedbacks.destroy', $fb) }}" onsubmit="return confirm('Hapus masukan ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-3 py-2 rounded-xl bg-red-50 hover:bg-red-100 text-red-700 text-xs font-semibold cursor-pointer">
                        Hapus
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-2xl border border-[#E2D3BF]/70 p-8 text-center text-sm text-[#4F3326]/60">
            Belum ada kritik &amp; saran yang masuk.
        </div>
    @endforelse
</div>
@endsection
