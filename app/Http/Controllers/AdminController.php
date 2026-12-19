<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Feedback;
use App\Models\Menu;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $todayRevenue = Order::whereDate('created_at', today())
            ->where('status', 'completed')
            ->sum('total_amount');

        $totalRevenue = Order::where('status', 'completed')->sum('total_amount');
        $totalOrders = Order::count();
        $pendingOrders = Order::whereIn('status', ['pending', 'processing'])->count();
        $totalMenus = Menu::count();
        $totalFeedbacks = Feedback::count();

        $recentOrders = Order::with(['items', 'user'])
            ->latest()
            ->take(8)
            ->get();

        return view('admin.dashboard', compact(
            'todayRevenue',
            'totalRevenue',
            'totalOrders',
            'pendingOrders',
            'totalMenus',
            'totalFeedbacks',
            'recentOrders'
        ));
    }

    public function menus(): View
    {
        $categories = Category::orderBy('sort_order')->get();
        $menus = Menu::with('category')->latest()->get();

        return view('admin.menus', compact('categories', 'menus'));
    }

    public function storeMenu(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:300'],
            'price' => ['required', 'integer', 'min:1000'],
            'image' => ['nullable', 'image', 'max:2048'],
            'preset_image' => ['nullable', 'string'],
            'is_available' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        $imagePath = $validated['preset_image'] ?? 'images/menu/latte.jpg';
        if ($request->hasFile('image')) {
            $filename = time() . '_' . Str::slug($validated['name']) . '.' . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move(public_path('images/menu'), $filename);
            $imagePath = 'images/menu/' . $filename;
        }

        $slug = Str::slug($validated['name']);
        if (Menu::where('slug', $slug)->exists()) {
            $slug .= '-' . time();
        }

        Menu::create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'image' => $imagePath,
            'is_available' => $request->boolean('is_available', true),
            'is_featured' => $request->boolean('is_featured', false),
        ]);

        return back()->with('success', 'Menu berhasil ditambahkan.');
    }

    public function updateMenu(Request $request, Menu $menu): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:300'],
            'price' => ['required', 'integer', 'min:1000'],
            'image' => ['nullable', 'image', 'max:2048'],
            'is_available' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        $imagePath = $menu->image;
        if ($request->hasFile('image')) {
            $filename = time() . '_' . Str::slug($validated['name']) . '.' . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move(public_path('images/menu'), $filename);
            $imagePath = 'images/menu/' . $filename;
        }

        $menu->update([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'image' => $imagePath,
            'is_available' => $request->boolean('is_available'),
            'is_featured' => $request->boolean('is_featured'),
        ]);

        return back()->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroyMenu(Menu $menu): RedirectResponse
    {
        $menu->delete();

        return back()->with('success', 'Menu berhasil dihapus.');
    }

    public function orders(): View
    {
        $orders = Order::with(['items', 'user'])->latest()->paginate(15);

        return view('admin.orders', compact('orders'));
    }

    public function updateOrderStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,processing,completed,cancelled'],
        ]);

        $order->update([
            'status' => $validated['status'],
            'user_id' => $order->user_id ?? $request->user()->id,
        ]);

        return back()->with('success', "Status pesanan {$order->order_number} diperbarui.");
    }

    public function feedbacks(): View
    {
        $feedbacks = Feedback::latest()->get();

        return view('admin.feedbacks', compact('feedbacks'));
    }

    public function togglePublishFeedback(Feedback $feedback): RedirectResponse
    {
        $feedback->update(['is_published' => ! $feedback->is_published]);

        return back()->with('success', 'Status tampil testimoni diperbarui.');
    }

    public function destroyFeedback(Feedback $feedback): RedirectResponse
    {
        $feedback->delete();

        return back()->with('success', 'Masukan berhasil dihapus.');
    }

    public function users(): View
    {
        $users = User::latest()->get();

        return view('admin.users', compact('users'));
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email'],
            'role' => ['required', 'in:admin,kasir'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Akun staf berhasil dibuat.');
    }

    public function destroyUser(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Tidak dapat menghapus akun yang sedang aktif.');
        }

        $user->delete();

        return back()->with('success', 'Akun staf berhasil dihapus.');
    }
}
