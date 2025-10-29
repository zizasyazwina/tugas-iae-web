@extends('layouts.app')

@section('title', 'Keranjang & Pesanan - Commora')

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="max-w-5xl mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold mb-6">Keranjang & Pesanan</h1>

        <!-- Tabs -->
        <div class="flex border-b mb-6">
            <button type="button" data-tab="cart" 
                class="tab-btn flex-1 py-3 font-medium border-b-2 border-blue-600 text-blue-600 transition-all duration-200">
                Keranjang (<span id="cart-count">{{ $cartItems->count() ?? 0 }}</span>)
            </button>
            <button type="button" data-tab="orders" 
                class="tab-btn flex-1 py-3 font-medium text-gray-600 hover:text-blue-600 transition-all duration-200">
                Pesanan (<span id="orders-count">{{ $orders->count() ?? 0 }}</span>)
            </button>
        </div>

        <!-- Cart Content -->
        <div id="cart-content" class="tab-content transition-all duration-500 opacity-100 translate-x-0">
            @if($cartItems->isEmpty())
                <div class="text-center py-16 bg-white rounded-lg shadow-sm">
                    <i data-lucide="shopping-cart" class="w-16 h-16 mx-auto text-gray-300 mb-4"></i>
                    <h2 class="text-lg font-semibold mb-2">Tidak ada item di keranjang</h2>
                    <p class="text-gray-600 mb-4">Mulai berbelanja dan tambahkan produk ke keranjangmu!</p>
                    <a href="{{ url('/') }}" class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        Mulai Belanja
                    </a>
                </div>
            @endif
        </div>

        <!-- Orders Content -->
        <div id="orders-content" class="tab-content hidden opacity-0 -translate-x-4 transition-all duration-500">
            @if($orders->isEmpty())
                <div class="text-center py-16 bg-white rounded-lg shadow-sm">
                    <i data-lucide="package" class="w-16 h-16 mx-auto text-gray-300 mb-4"></i>
                    <h2 class="text-lg font-semibold mb-2">Belum ada pesanan</h2>
                    <p class="text-gray-600 mb-4">Pesananmu akan tampil di sini setelah checkout berhasil.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const tabButtons = document.querySelectorAll('.tab-btn');
    const cartContent = document.getElementById('cart-content');
    const ordersContent = document.getElementById('orders-content');

    tabButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            const target = btn.dataset.tab;

            // Reset semua tab ke default
            tabButtons.forEach(b => {
                b.classList.remove('border-b-2', 'border-blue-600', 'text-blue-600');
                b.classList.add('text-gray-600');
            });

            // Sembunyikan semua konten dengan efek halus
            [cartContent, ordersContent].forEach(content => {
                content.classList.add('opacity-0', 'hidden', '-translate-x-4');
                content.classList.remove('opacity-100', 'translate-x-0');
            });

            // Aktifkan tab yang diklik
            btn.classList.add('border-b-2', 'border-blue-600', 'text-blue-600');
            btn.classList.remove('text-gray-600');

            // Tampilkan konten sesuai tab
            const activeContent = (target === 'cart') ? cartContent : ordersContent;
            activeContent.classList.remove('hidden');
            setTimeout(() => {
                activeContent.classList.remove('opacity-0', '-translate-x-4');
                activeContent.classList.add('opacity-100', 'translate-x-0');
            }, 10); // biar transisi bisa kebaca browser
        });
    });
});
</script>
@endsection
