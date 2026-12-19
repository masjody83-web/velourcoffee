@extends('layouts.app')

@section('title', 'Kasir POS — Velour Coffee')

@section('content')
<div class="min-h-screen flex flex-col bg-[#F7F1E8]">
    {{-- Top Bar --}}
    <header class="h-16 bg-[#261710] text-[#F7F1E8] px-6 flex items-center justify-between border-b border-white/10 shrink-0">
        <div class="flex items-center gap-4">
            <span class="font-serif font-bold tracking-[0.16em] text-base">VELOUR <span class="text-[#C48B52]">POS</span></span>
            <span class="hidden sm:inline-block px-3 py-1 rounded-full bg-white/10 text-xs text-[#E6C594]">
                Penjualan Hari Ini: <strong>Rp {{ number_format($todaySales, 0, ',', '.') }}</strong>
            </span>
        </div>

        <div class="flex items-center gap-3 text-xs">
            <span class="hidden md:inline text-[#EFE5D8]/75">Kasir: <strong class="text-white">{{ auth()->user()->name }}</strong></span>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="px-3 py-1.5 rounded-lg bg-[#C48B52] text-white font-semibold hover:bg-[#AD753D] transition">
                    Admin Panel
                </a>
            @endif
            <a href="{{ route('home') }}" class="px-3 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 transition">Website</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-500/80 hover:bg-red-600 text-white font-semibold cursor-pointer">Logout</button>
            </form>
        </div>
    </header>

    @if (session('success'))
        <div class="mx-6 mt-4 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-2.5 text-sm text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    {{-- Main Split Layout (iPad & Desktop side-by-side, Mobile stacked) --}}
    <div class="flex-1 grid md:grid-cols-12 gap-4 sm:gap-6 p-4 sm:p-6">
        {{-- Left: Menu Catalog --}}
        <div class="md:col-span-7 lg:col-span-8 flex flex-col gap-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap gap-2">
                    <button type="button" onclick="filterPos('all', this)" class="pos-cat px-4 py-2 rounded-full text-xs font-semibold bg-[#261710] text-white cursor-pointer">All</button>
                    @foreach ($categories as $cat)
                        <button type="button" onclick="filterPos('{{ $cat->slug }}', this)" class="pos-cat px-4 py-2 rounded-full text-xs font-semibold bg-white border border-[#E2D3BF] text-[#4F3326] cursor-pointer">{{ $cat->name }}</button>
                    @endforeach
                </div>
                <input type="text" id="pos-search" oninput="searchPos()" placeholder="Cari menu..."
                       class="rounded-full border border-[#E2D3BF] bg-white px-4 py-2 text-xs w-48 focus:border-[#C48B52] focus:outline-none">
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4" id="pos-menu-grid">
                @foreach ($menus as $menu)
                    <button type="button"
                            data-cat="{{ $menu->category->slug }}"
                            data-name="{{ strtolower($menu->name) }}"
                            onclick="addPosItem({{ $menu->id }}, @js($menu->name), {{ $menu->price }})"
                            class="pos-item text-left bg-white rounded-2xl border border-[#E2D3BF]/70 p-3 hover:border-[#C48B52] hover:shadow-md transition cursor-pointer flex flex-col">
                        <img src="{{ asset($menu->image ?? 'images/menu/latte.jpg') }}" class="w-full aspect-square object-cover rounded-xl mb-2.5">
                        <div class="font-serif font-bold text-sm text-[#261710] leading-snug">{{ $menu->name }}</div>
                        <div class="text-xs font-bold text-[#C48B52] mt-auto pt-1">{{ $menu->formatted_price }}</div>
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Right: Order Panel & Active Queue --}}
        <div class="md:col-span-5 lg:col-span-4 bg-white rounded-3xl border border-[#E2D3BF]/80 shadow-lg flex flex-col overflow-hidden">
            {{-- Panel Tabs --}}
            <div class="grid grid-cols-2 bg-[#EFE5D8]/70 p-1.5 gap-1">
                <button type="button" id="btn-tab-pos" onclick="switchPosTab('pos')" class="py-2 rounded-2xl text-xs font-bold bg-[#261710] text-white cursor-pointer">
                    Transaksi Baru
                </button>
                <button type="button" id="btn-tab-queue" onclick="switchPosTab('queue')" class="py-2 rounded-2xl text-xs font-bold text-[#4F3326] cursor-pointer">
                    Antrean ({{ $activeOrders->count() }})
                </button>
            </div>

            {{-- Tab 1: New POS Order --}}
            <div id="panel-pos" class="p-5 flex-1 flex flex-col gap-4 overflow-y-auto">
                <div id="pos-cart-list" class="space-y-2.5 min-h-[120px]">
                    <div class="text-center text-xs text-[#4F3326]/60 py-8">Klik menu di sebelah kiri untuk menambahkan item.</div>
                </div>

                <div class="border-t border-[#E2D3BF] pt-4 space-y-3 text-xs">
                    <div class="grid grid-cols-2 gap-2.5">
                        <div>
                            <label class="block font-semibold mb-1">Nama Pelanggan</label>
                            <input type="text" id="pos-customer" value="Walk-in Guest" class="w-full rounded-xl border border-[#E2D3BF] px-3 py-2">
                        </div>
                        <div>
                            <label class="block font-semibold mb-1">Tipe &amp; Meja</label>
                            <div class="flex gap-1.5">
                                <select id="pos-type" class="w-full rounded-xl border border-[#E2D3BF] px-2 py-2">
                                    <option value="dine_in">Dine In</option>
                                    <option value="takeaway">Takeaway</option>
                                </select>
                                <input type="text" id="pos-table" placeholder="Meja" class="w-16 rounded-xl border border-[#E2D3BF] px-2 py-2">
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2.5">
                        <div>
                            <label class="block font-semibold mb-1">Metode Bayar</label>
                            <select id="pos-payment" onchange="toggleCashInput()" class="w-full rounded-xl border border-[#E2D3BF] px-3 py-2">
                                <option value="cash">Cash</option>
                                <option value="qris">QRIS</option>
                                <option value="debit">Debit</option>
                            </select>
                        </div>
                        <div id="cash-box">
                            <label class="block font-semibold mb-1">Uang Diterima</label>
                            <input type="number" id="pos-paid" oninput="updateChange()" placeholder="0" class="w-full rounded-xl border border-[#E2D3BF] px-3 py-2">
                        </div>
                    </div>

                    <div class="bg-[#FCFAF7] rounded-2xl p-3.5 border border-[#E2D3BF]/70 space-y-1.5">
                        <div class="flex justify-between text-sm font-bold text-[#261710]">
                            <span>Total</span>
                            <span id="pos-total" class="text-[#C48B52]">Rp 0</span>
                        </div>
                        <div class="flex justify-between text-xs text-[#4F3326]">
                            <span>Kembalian</span>
                            <span id="pos-change" class="font-semibold">Rp 0</span>
                        </div>
                    </div>

                    <button type="button" onclick="submitPosOrder()" id="pos-submit"
                            class="w-full py-3 rounded-xl bg-[#C48B52] hover:bg-[#AD753D] text-white font-bold text-sm transition cursor-pointer">
                        Proses &amp; Cetak Struk
                    </button>
                </div>
            </div>

            {{-- Tab 2: Active Queue --}}
            <div id="panel-queue" class="hidden p-5 flex-1 overflow-y-auto space-y-3">
                @forelse ($activeOrders as $order)
                    <div class="p-4 rounded-2xl bg-[#FCFAF7] border border-[#E2D3BF]/80 space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-sm text-[#261710]">{{ $order->order_number }}</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-amber-100 text-amber-800">{{ $order->order_type }} • {{ $order->status }}</span>
                        </div>
                        <div class="text-xs text-[#4F3326]">{{ $order->customer_name }} {{ $order->customer_phone ? "({$order->customer_phone})" : '' }}</div>
                        <div class="text-xs text-[#4F3326]/80 space-y-0.5">
                            @foreach ($order->items as $item)
                                <div>{{ $item->quantity }}x {{ $item->menu_name }}</div>
                            @endforeach
                        </div>
                        <div class="flex items-center justify-between pt-2 border-t border-[#E2D3BF]/60">
                            <span class="font-bold text-sm text-[#C48B52]">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                            <div class="flex gap-1.5">
                                <form method="POST" action="{{ route('kasir.orders.status', $order) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="completed">
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-semibold cursor-pointer">Selesai</button>
                                </form>
                                <a href="{{ route('kasir.receipt', $order) }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-[#261710] text-white text-xs font-semibold">Struk</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-xs text-[#4F3326]/60 py-10">Tidak ada antrean pesanan saat ini.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let posCart = [];

    function fmt(n) {
        return 'Rp ' + Number(n).toLocaleString('id-ID');
    }

    function switchPosTab(tab) {
        document.getElementById('panel-pos').classList.toggle('hidden', tab !== 'pos');
        document.getElementById('panel-queue').classList.toggle('hidden', tab !== 'queue');
        document.getElementById('btn-tab-pos').className = tab === 'pos'
            ? 'py-2 rounded-2xl text-xs font-bold bg-[#261710] text-white cursor-pointer'
            : 'py-2 rounded-2xl text-xs font-bold text-[#4F3326] cursor-pointer';
        document.getElementById('btn-tab-queue').className = tab === 'queue'
            ? 'py-2 rounded-2xl text-xs font-bold bg-[#C48B52] text-white cursor-pointer'
            : 'py-2 rounded-2xl text-xs font-bold text-[#4F3326] cursor-pointer';
    }

    function filterPos(cat, el) {
        document.querySelectorAll('.pos-cat').forEach(b => {
            b.className = 'pos-cat px-4 py-2 rounded-full text-xs font-semibold bg-white border border-[#E2D3BF] text-[#4F3326] cursor-pointer';
        });
        el.className = 'pos-cat px-4 py-2 rounded-full text-xs font-semibold bg-[#261710] text-white cursor-pointer';
        document.querySelectorAll('.pos-item').forEach(card => {
            card.dataset.catMatch = (cat === 'all' || card.dataset.cat === cat) ? '1' : '0';
        });
        searchPos();
    }

    function searchPos() {
        const q = document.getElementById('pos-search').value.toLowerCase();
        document.querySelectorAll('.pos-item').forEach(card => {
            const catOk = card.dataset.catMatch !== '0';
            const nameOk = card.dataset.name.includes(q);
            card.style.display = (catOk && nameOk) ? 'flex' : 'none';
        });
    }

    function addPosItem(id, name, price) {
        const found = posCart.find(i => i.menu_id === id);
        if (found) found.quantity++;
        else posCart.push({ menu_id: id, name, price, quantity: 1 });
        renderPosCart();
    }

    function changePosQty(id, delta) {
        const found = posCart.find(i => i.menu_id === id);
        if (!found) return;
        found.quantity += delta;
        if (found.quantity <= 0) posCart = posCart.filter(i => i.menu_id !== id);
        renderPosCart();
    }

    function getPosTotal() {
        return posCart.reduce((s, i) => s + i.price * i.quantity, 0);
    }

    function renderPosCart() {
        const list = document.getElementById('pos-cart-list');
        if (posCart.length === 0) {
            list.innerHTML = '<div class="text-center text-xs text-[#4F3326]/60 py-8">Klik menu di sebelah kiri untuk menambahkan item.</div>';
        } else {
            list.innerHTML = posCart.map(i => `
                <div class="flex items-center justify-between gap-2 p-2.5 rounded-xl bg-[#FCFAF7] border border-[#E2D3BF]/70">
                    <div>
                        <div class="text-xs font-bold text-[#261710]">${i.name}</div>
                        <div class="text-[11px] text-[#C48B52]">${fmt(i.price)}</div>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <button type="button" onclick="changePosQty(${i.menu_id}, -1)" class="w-6 h-6 rounded bg-white border border-[#E2D3BF] text-xs font-bold cursor-pointer">-</button>
                        <span class="text-xs font-bold w-4 text-center">${i.quantity}</span>
                        <button type="button" onclick="changePosQty(${i.menu_id}, 1)" class="w-6 h-6 rounded bg-white border border-[#E2D3BF] text-xs font-bold cursor-pointer">+</button>
                    </div>
                </div>
            `).join('');
        }
        const total = getPosTotal();
        document.getElementById('pos-total').textContent = fmt(total);
        if (document.getElementById('pos-payment').value === 'cash' && !document.getElementById('pos-paid').value) {
            document.getElementById('pos-paid').value = total || '';
        }
        updateChange();
    }

    function toggleCashInput() {
        const isCash = document.getElementById('pos-payment').value === 'cash';
        document.getElementById('cash-box').style.display = isCash ? 'block' : 'none';
        updateChange();
    }

    function updateChange() {
        const total = getPosTotal();
        const isCash = document.getElementById('pos-payment').value === 'cash';
        const paid = isCash ? Number(document.getElementById('pos-paid').value || 0) : total;
        const change = Math.max(0, paid - total);
        document.getElementById('pos-change').textContent = fmt(change);
    }

    async function submitPosOrder() {
        if (posCart.length === 0) {
            alert('Pilih minimal 1 menu.');
            return;
        }
        const total = getPosTotal();
        const payment = document.getElementById('pos-payment').value;
        const paid = payment === 'cash' ? Number(document.getElementById('pos-paid').value || 0) : total;
        if (paid < total) {
            alert('Uang diterima kurang dari total pesanan.');
            return;
        }

        const btn = document.getElementById('pos-submit');
        btn.disabled = true;
        btn.textContent = 'Menyimpan...';

        try {
            const res = await fetch(@json(route('kasir.orders.store')), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    customer_name: document.getElementById('pos-customer').value || 'Walk-in Guest',
                    order_type: document.getElementById('pos-type').value,
                    table_number: document.getElementById('pos-table').value,
                    payment_method: payment,
                    paid_amount: paid,
                    items: posCart.map(i => ({ menu_id: i.menu_id, quantity: i.quantity }))
                })
            });
            const data = await res.json();
            if (!res.ok) {
                alert(data.message || 'Gagal menyimpan transaksi.');
                return;
            }
            posCart = [];
            document.getElementById('pos-paid').value = '';
            renderPosCart();
            window.open(data.receipt_url, '_blank');
            location.reload();
        } catch (e) {
            alert('Terjadi kesalahan jaringan.');
        } finally {
            btn.disabled = false;
            btn.textContent = 'Proses & Cetak Struk';
        }
    }
</script>
@endpush
