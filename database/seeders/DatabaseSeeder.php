<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Feedback;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@velourcoffee.my.id'],
            [
                'name' => 'Admin Velour',
                'role' => 'admin',
                'password' => Hash::make('password'),
            ]
        );

        $kasir = User::updateOrCreate(
            ['email' => 'kasir@velourcoffee.my.id'],
            [
                'name' => 'Kasir Velour',
                'role' => 'kasir',
                'password' => Hash::make('password'),
            ]
        );

        $categories = [
            ['name' => 'Espresso', 'slug' => 'espresso', 'sort_order' => 1],
            ['name' => 'Latte', 'slug' => 'latte', 'sort_order' => 2],
            ['name' => 'Cappuccino', 'slug' => 'cappuccino', 'sort_order' => 3],
            ['name' => 'Manual Brew', 'slug' => 'manual-brew', 'sort_order' => 4],
            ['name' => 'Tea', 'slug' => 'tea', 'sort_order' => 5],
            ['name' => 'Snacks', 'slug' => 'snacks', 'sort_order' => 6],
        ];

        $catMap = [];
        foreach ($categories as $cat) {
            $model = Category::updateOrCreate(['slug' => $cat['slug']], $cat);
            $catMap[$cat['slug']] = $model->id;
        }

        $menus = [
            [
                'category_id' => $catMap['espresso'],
                'name' => 'Espresso',
                'slug' => 'espresso',
                'description' => 'Kopi pekat dan kaya rasa.',
                'price' => 25000,
                'image' => 'images/menu/espresso.jpg',
                'is_available' => true,
                'is_featured' => true,
            ],
            [
                'category_id' => $catMap['latte'],
                'name' => 'Cafe Latte',
                'slug' => 'cafe-latte',
                'description' => 'Susu creamy dan espresso premium.',
                'price' => 35000,
                'image' => 'images/menu/latte.jpg',
                'is_available' => true,
                'is_featured' => true,
            ],
            [
                'category_id' => $catMap['cappuccino'],
                'name' => 'Cappuccino',
                'slug' => 'cappuccino',
                'description' => 'Foam lembut dan aroma khas.',
                'price' => 34000,
                'image' => 'images/menu/cappuccino.jpg',
                'is_available' => true,
                'is_featured' => true,
            ],
            [
                'category_id' => $catMap['tea'],
                'name' => 'Premium Tea',
                'slug' => 'premium-tea',
                'description' => 'Teh pilihan berkualitas tinggi.',
                'price' => 28000,
                'image' => 'images/menu/tea.jpg',
                'is_available' => true,
                'is_featured' => true,
            ],
            [
                'category_id' => $catMap['manual-brew'],
                'name' => 'V60 Single Origin',
                'slug' => 'v60-single-origin',
                'description' => 'Seduhan manual biji Gayo Nusantara.',
                'price' => 32000,
                'image' => 'images/about-pourover.jpg',
                'is_available' => true,
                'is_featured' => false,
            ],
            [
                'category_id' => $catMap['snacks'],
                'name' => 'Butter Croissant',
                'slug' => 'butter-croissant',
                'description' => 'Pastry renyah berlapis mentega hangat.',
                'price' => 26000,
                'image' => 'images/menu/croissant.jpg',
                'is_available' => true,
                'is_featured' => false,
            ],
            [
                'category_id' => $catMap['latte'],
                'name' => 'Caramel Macchiato',
                'slug' => 'caramel-macchiato',
                'description' => 'Espresso, susu segar, dan saus karamel.',
                'price' => 38000,
                'image' => 'images/menu/latte.jpg',
                'is_available' => true,
                'is_featured' => false,
            ],
            [
                'category_id' => $catMap['espresso'],
                'name' => 'Americano',
                'slug' => 'americano',
                'description' => 'Espresso double shot yang segar dan ringan.',
                'price' => 24000,
                'image' => 'images/menu/espresso.jpg',
                'is_available' => true,
                'is_featured' => false,
            ],
        ];

        $menuModels = [];
        foreach ($menus as $m) {
            $menuModels[$m['slug']] = Menu::updateOrCreate(['slug' => $m['slug']], $m);
        }

        $feedbacks = [
            [
                'name' => 'Budi',
                'email' => 'budi@example.com',
                'rating' => 5,
                'message' => 'Latte art sangat cantik dan rasanya nikmat. Suasana yang nyaman untuk santai atau kerja.',
                'is_published' => true,
            ],
            [
                'name' => 'Nadia Putri',
                'email' => 'nadia@example.com',
                'rating' => 5,
                'message' => 'Manual brew V60-nya wangi dan clean banget. Baristanya ramah dan tempatnya estetik!',
                'is_published' => true,
            ],
            [
                'name' => 'Raka Pratama',
                'email' => 'raka@example.com',
                'rating' => 5,
                'message' => 'Cappuccino dan Butter Croissant jadi combo favorit tiap pagi sebelum kerja.',
                'is_published' => true,
            ],
        ];

        foreach ($feedbacks as $fb) {
            Feedback::firstOrCreate(
                ['email' => $fb['email'], 'name' => $fb['name']],
                $fb
            );
        }

        if (Order::count() === 0) {
            $order1 = Order::create([
                'order_number' => 'VLC-' . date('Ymd') . '-001',
                'user_id' => $kasir->id,
                'customer_name' => 'Budi Santoso',
                'order_type' => 'dine_in',
                'table_number' => '04',
                'payment_method' => 'qris',
                'total_amount' => 61000,
                'paid_amount' => 61000,
                'change_amount' => 0,
                'status' => 'completed',
            ]);

            OrderItem::create([
                'order_id' => $order1->id,
                'menu_id' => $menuModels['cafe-latte']->id,
                'menu_name' => 'Cafe Latte',
                'price' => 35000,
                'quantity' => 1,
                'subtotal' => 35000,
            ]);

            OrderItem::create([
                'order_id' => $order1->id,
                'menu_id' => $menuModels['butter-croissant']->id,
                'menu_name' => 'Butter Croissant',
                'price' => 26000,
                'quantity' => 1,
                'subtotal' => 26000,
            ]);

            $order2 = Order::create([
                'order_number' => 'VLC-' . date('Ymd') . '-002',
                'user_id' => null,
                'customer_name' => 'Siti Rahma',
                'customer_phone' => '081234567890',
                'order_type' => 'online',
                'payment_method' => 'cash',
                'total_amount' => 62000,
                'paid_amount' => 0,
                'change_amount' => 0,
                'status' => 'pending',
                'notes' => 'Less sugar untuk Cappuccino.',
            ]);

            OrderItem::create([
                'order_id' => $order2->id,
                'menu_id' => $menuModels['cappuccino']->id,
                'menu_name' => 'Cappuccino',
                'price' => 34000,
                'quantity' => 1,
                'subtotal' => 34000,
            ]);

            OrderItem::create([
                'order_id' => $order2->id,
                'menu_id' => $menuModels['premium-tea']->id,
                'menu_name' => 'Premium Tea',
                'price' => 28000,
                'quantity' => 1,
                'subtotal' => 28000,
            ]);
        }
    }
}
