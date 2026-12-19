<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class KasirController extends Controller
{
    public function pos(): View
    {
        $categories = Category::orderBy('sort_order')->get();
        $menus = Menu::with('category')
            ->where('is_available', true)
            ->orderBy('name')
            ->get();

        $activeOrders = Order::with('items')
            ->whereIn('status', ['pending', 'processing'])
            ->latest()
            ->get();

        $recentCompleted = Order::with('items')
            ->where('status', 'completed')
            ->whereDate('created_at', today())
            ->latest()
            ->take(10)
            ->get();

        $todaySales = Order::whereDate('created_at', today())
            ->where('status', 'completed')
            ->sum('total_amount');

        return view('kasir.pos', compact(
            'categories',
            'menus',
            'activeOrders',
            'recentCompleted',
            'todaySales'
        ));
    }

    public function storeOrder(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:100'],
            'order_type' => ['required', 'in:dine_in,takeaway'],
            'table_number' => ['nullable', 'string', 'max:20'],
            'payment_method' => ['required', 'in:cash,qris,debit'],
            'paid_amount' => ['required', 'integer', 'min:0'],
            'notes' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.menu_id' => ['required', 'exists:menus,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:50'],
        ]);

        $order = DB::transaction(function () use ($validated, $request) {
            $menuIds = collect($validated['items'])->pluck('menu_id');
            $menus = Menu::whereIn('id', $menuIds)->where('is_available', true)->get()->keyBy('id');

            $total = 0;
            $preparedItems = [];

            foreach ($validated['items'] as $item) {
                $menu = $menus->get($item['menu_id']);
                if (! $menu) {
                    continue;
                }
                $qty = (int) $item['quantity'];
                $subtotal = $menu->price * $qty;
                $total += $subtotal;
                $preparedItems[] = [
                    'menu_id' => $menu->id,
                    'menu_name' => $menu->name,
                    'price' => $menu->price,
                    'quantity' => $qty,
                    'subtotal' => $subtotal,
                ];
            }

            if (empty($preparedItems)) {
                abort(422, 'Tidak ada item valid.');
            }

            $paid = $validated['payment_method'] === 'cash'
                ? (int) $validated['paid_amount']
                : $total;

            if ($paid < $total) {
                abort(422, 'Nominal pembayaran kurang dari total pesanan.');
            }

            $orderNumber = 'VLC-' . date('Ymd') . '-' . str_pad((string) (Order::whereDate('created_at', today())->count() + 1), 3, '0', STR_PAD_LEFT);

            $order = Order::create([
                'order_number' => $orderNumber,
                'user_id' => $request->user()->id,
                'customer_name' => $validated['customer_name'],
                'order_type' => $validated['order_type'],
                'table_number' => $validated['table_number'] ?? null,
                'payment_method' => $validated['payment_method'],
                'total_amount' => $total,
                'paid_amount' => $paid,
                'change_amount' => max(0, $paid - $total),
                'status' => 'completed',
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($preparedItems as $itemData) {
                $order->items()->create($itemData);
            }

            return $order->load('items');
        });

        return response()->json([
            'message' => 'Transaksi berhasil disimpan.',
            'order' => $order,
            'receipt_url' => route('kasir.receipt', $order),
        ], 201);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,processing,completed,cancelled'],
        ]);

        $data = [
            'status' => $validated['status'],
            'user_id' => $request->user()->id,
        ];

        if ($validated['status'] === 'completed' && $order->paid_amount === 0) {
            $data['paid_amount'] = $order->total_amount;
            $data['change_amount'] = 0;
        }

        $order->update($data);

        return back()->with('success', "Pesanan {$order->order_number} diperbarui menjadi {$validated['status']}.");
    }

    public function receipt(Order $order): View
    {
        $order->load(['items', 'user']);

        return view('kasir.receipt', compact('order'));
    }
}
