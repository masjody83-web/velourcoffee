@extends('layouts.admin')

@section('title', 'Pesanan & Transaksi — Velour Coffee')
@section('heading', 'Pesanan & Transaksi')

@section('content')
<div class="bg-white rounded-2xl border border-[#E2D3BF]/70 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-[#FCFAF7] text-xs uppercase text-[#4F3326]/70 border-b border-[#E2D3BF]/60">
                <tr>
                    <th class="px-6 py-3.5">Kode</th>
                    <th class="px-6 py-3.5">Pelanggan</th>
                    <th class="px-6 py-3.5">Item</th>
                    <th class="px-6 py-3.5">Total</th>
                    <th class="px-6 py-3.5">Status</th>
                    <th class="px-6 py-3.5">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2D3BF]/50">
                @forelse ($orders as $order)
                    <tr>
                        <td class="px-6 py-4 font-semibold">
                            <div>{{ $order->order_number }}</div>
                            <div class="text-[11px] text-[#4F3326]/65">{{ $order->created_at->format('d M Y H:i') }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-medium">{{ $order->customer_name }}</div>
                            <div class="text-xs text-[#C48B52] uppercase">{{ str_replace('_', ' ', $order->order_type) }}</div>
                        </td>
                        <td class="px-6 py-4 text-xs space-y-0.5">
                            @foreach ($order->items as $item)
                                <div>{{ $item->quantity }}x {{ $item->menu_name }}</div>
                            @endforeach
                        </td>
                        <td class="px-6 py-4 font-bold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">
                            <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <select name="status" onchange="this.form.submit()" class="rounded-lg border border-[#E2D3BF] px-2.5 py-1.5 text-xs">
                                    <option value="pending" @selected($order->status === 'pending')>Pending</option>
                                    <option value="processing" @selected($order->status === 'processing')>Processing</option>
                                    <option value="completed" @selected($order->status === 'completed')>Completed</option>
                                    <option value="cancelled" @selected($order->status === 'cancelled')>Cancelled</option>
                                </select>
                            </form>
                        </td>
                        <td class="px-6 py-4">
                            <a href="{{ route('kasir.receipt', $order) }}" target="_blank" class="text-xs font-semibold text-[#C48B52] hover:underline">
                                Lihat Struk
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-[#4F3326]/60">Belum ada pesanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-[#E2D3BF]/50">
        {{ $orders->links() }}
    </div>
</div>
@endsection
