<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk {{ $order->order_number }} — Velour Coffee</title>
    <style>
        body { font-family: monospace; max-width: 320px; margin: 20px auto; padding: 16px; color: #261710; background: #fff; }
        .center { text-align: center; }
        .line { border-top: 1px dashed #999; margin: 10px 0; }
        table { width: 100%; font-size: 12px; border-collapse: collapse; }
        td { padding: 3px 0; }
        .right { text-align: right; }
        .bold { font-weight: bold; }
        @media print { .no-print { display: none; } body { margin: 0; } }
    </style>
</head>
<body>
    <div class="center">
        <div class="bold" style="font-size: 16px;">VELOUR COFFEE</div>
        <div style="font-size: 11px;">Komplek GBA 2, Ciganitri, Kab. Bandung</div>
        <div style="font-size: 11px;">+62 838-7716-2144</div>
    </div>

    <div class="line"></div>
    <table style="font-size: 11px;">
        <tr><td>No. Order</td><td class="right bold">{{ $order->order_number }}</td></tr>
        <tr><td>Tanggal</td><td class="right">{{ $order->created_at->format('d/m/Y H:i') }}</td></tr>
        <tr><td>Pelanggan</td><td class="right">{{ $order->customer_name }}</td></tr>
        <tr><td>Kasir</td><td class="right">{{ $order->user->name ?? 'Online' }}</td></tr>
        <tr><td>Tipe</td><td class="right">{{ strtoupper(str_replace('_', ' ', $order->order_type)) }} {{ $order->table_number ? "(Meja {$order->table_number})" : '' }}</td></tr>
    </table>
    <div class="line"></div>

    <table>
        @foreach ($order->items as $item)
            <tr>
                <td colspan="2" class="bold">{{ $item->menu_name }}</td>
            </tr>
            <tr>
                <td>{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                <td class="right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
            </tr>
        @endforeach
    </table>

    <div class="line"></div>
    <table>
        <tr class="bold"><td>TOTAL</td><td class="right">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td></tr>
        <tr><td>Bayar ({{ strtoupper($order->payment_method) }})</td><td class="right">Rp {{ number_format($order->paid_amount, 0, ',', '.') }}</td></tr>
        <tr><td>Kembali</td><td class="right">Rp {{ number_format($order->change_amount, 0, ',', '.') }}</td></tr>
    </table>
    <div class="line"></div>

    <div class="center" style="font-size: 11px; margin-top: 12px;">
        Terima kasih telah berkunjung!<br>
        <em>Crafting Warmth in Every Cup</em>
    </div>

    <div class="center no-print" style="margin-top: 20px;">
        <button onclick="window.print()" style="padding: 8px 16px; background: #261710; color: #fff; border: none; border-radius: 6px; cursor: pointer;">Cetak Struk</button>
    </div>
</body>
</html>
