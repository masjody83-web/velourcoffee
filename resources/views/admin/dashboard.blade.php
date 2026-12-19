@extends('layouts.admin')

@section('title', 'Dashboard Admin — Velour Coffee')
@section('heading', 'Ringkasan Operasional')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-2xl border border-[#E2D3BF]/70 p-6 shadow-sm">
        <div class="text-xs font-semibold uppercase tracking-wider text-[#4F3326]/65">Pendapatan Hari Ini</div>
        <div class="font-serif text-2xl font-bold text-[#261710] mt-2">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</div>
        <div class="text-xs text-[#C48B52] mt-1">Total keseluruhan: Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-[#E2D3BF]/70 p-6 shadow-sm">
        <div class="text-xs font-semibold uppercase tracking-wider text-[#4F3326]/65">Pesanan Aktif</div>
        <div class="font-serif text-2xl font-bold text-[#C48B52] mt-2">{{ $pendingOrders }}</div>
        <div class="text-xs text-[#4F3326]/70 mt-1">Dari total {{ $totalOrders }} pesanan</div>
    </div>
    <div class="bg-white rounded-2xl border border-[#E2D3BF]/70 p-6 shadow-sm">
        <div class="text-xs font-semibold uppercase tracking-wider text-[#4F3326]/65">Total Menu</div>
        <div class="font-serif text-2xl font-bold text-[#261710] mt-2">{{ $totalMenus }}</div>
        <div class="text-xs text-[#4F3326]/70 mt-1"><a href="{{ route('admin.menus') }}" class="text-[#C48B52] hover:underline">Kelola daftar menu &rarr;</a></div>
    </div>
    <div class="bg-white rounded-2xl border border-[#E2D3BF]/70 p-6 shadow-sm">
        <div class="text-xs font-semibold uppercase tracking-wider text-[#4F3326]/65">Kritik &amp; Saran</div>
        <div class="font-serif text-2xl font-bold text-[#261710] mt-2">{{ $totalFeedbacks }}</div>
        <div class="text-xs text-[#4F3326]/70 mt-1"><a href="{{ route('admin.feedbacks') }}" class="text-[#C48B52] hover:underline">Lihat masukan &rarr;</a></div>
    </div>
</div>

<div class="bg-white rounded-2xl border border-[#E2D3BF]/70 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-[#E2D3BF]/70 flex items-center justify-between">
        <h2 class="font-serif text-lg font-bold text-[#261710]">Pesanan Terbaru</h2>
        <a href="{{ route('admin.orders') }}" class="text-xs font-semibold text-[#C48B52] hover:underline">Lihat Semua</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-[#FCFAF7] text-xs uppercase text-[#4F3326]/70 border-b border-[#E2D3BF]/60">
                <tr>
                    <th class="px-6 py-3">Kode</th>
                    <th class="px-6 py-3">Pelanggan</th>
                    <th class="px-6 py-3">Tipe</th>
                    <th class="px-6 py-3">Total</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3">Kasir</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2D3BF]/50">
                @forelse ($recentOrders as $order)
                    <tr>
                        <td class="px-6 py-3.5 font-semibold">{{ $order->order_number }}</td>
                        <td class="px-6 py-3.5">{{ $order->customer_name }}</td>
                        <td class="px-6 py-3.5 uppercase text-xs">{{ str_replace('_', ' ', $order->order_type) }}</td>
                        <td class="px-6 py-3.5 font-semibold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        <td class="px-6 py-3.5">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                                {{ $order->status === 'completed' ? 'bg-emerald-100 text-emerald-800' : '' }}
                                {{ $order->status === 'pending' ? 'bg-amber-100 text-amber-800' : '' }}
                                {{ $order->status === 'processing' ? 'bg-blue-100 text-blue-800' : '' }}
                                {{ $order->status === 'cancelled' ? 'bg-red-100 text-red-700' : '' }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-3.5 text-xs text-[#4F3326]/75">{{ $order->user->name ?? 'Online' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-[#4F3326]/60">Belum ada transaksi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
