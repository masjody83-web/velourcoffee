<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Feedback;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $categories = Category::orderBy('sort_order')->get();
        $menus = Menu::with('category')
            ->where('is_available', true)
            ->orderByDesc('is_featured')
            ->orderBy('id')
            ->get();

        $testimonials = Feedback::where('is_published', true)
            ->latest()
            ->take(6)
            ->get();

        return view('home', compact('categories', 'menus', 'testimonials'));
    }

    public function storeFeedback(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'message' => ['required', 'string', 'max:1000'],
        ]);

        Feedback::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'rating' => $validated['rating'] ?? 5,
            'message' => $validated['message'],
            'is_published' => false,
        ]);

        return redirect('/#kritik-saran')->with('feedback_success', 'Terima kasih! Kritik & saran Anda telah kami terima.');
    }

    public function storeOnlineOrder(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:100'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'payment_method' => ['required', 'in:cash,qris,debit'],
            'notes' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.menu_id' => ['required', 'exists:menus,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:50'],
        ]);

        $order = DB::transaction(function () use ($validated) {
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
                abort(422, 'Menu yang dipilih tidak tersedia.');
            }

            $orderNumber = 'VLC-' . date('Ymd') . '-' . str_pad((string) (Order::whereDate('created_at', today())->count() + 1), 3, '0', STR_PAD_LEFT);

            $order = Order::create([
                'order_number' => $orderNumber,
                'customer_name' => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'],
                'order_type' => 'online',
                'payment_method' => $validated['payment_method'],
                'total_amount' => $total,
                'paid_amount' => 0,
                'change_amount' => 0,
                'status' => 'pending',
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($preparedItems as $itemData) {
                $order->items()->create($itemData);
            }

            return $order->load('items');
        });

        return response()->json([
            'message' => 'Pesanan online berhasil dibuat!',
            'order' => $order,
        ], 201);
    }
}
