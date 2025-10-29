<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Post;
use App\Models\Community;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    /**
     * Menampilkan halaman checkout.
     * (Method checkout tetap sama seperti sebelumnya)
     */
    public function checkout(Post $post)
    {
        if ($post->post_type !== 'jual_beli' || $post->status !== 'published') {
            return redirect()->route('home')->with('error', 'Produk tidak tersedia.');
        }
        $cities = [ /* ... data kota ... */ ];
        // $communitiesForModal = ... (jika Anda masih pakai modal)
        // return view('orders.checkout', compact('post', 'cities', 'communitiesForModal'));
         return view('orders.checkout', compact('post', 'cities')); // Versi minimalis

         // Ambil data komunitas untuk modal (WAJIB ADA agar tidak error)
        $communitiesForModal = collect();
        if (Auth::check()) {
             $communitiesForModal = Auth::user()->communities()->orderBy('name')->pluck('name', 'id');
             // Atau $communitiesForModal = cache()->get('modal_communities_list_all'); jika pakai cache semua
        }

        // Kirim $post, $cities, dan $communitiesForModal
        return view('orders.checkout', compact('post', 'cities', 'communitiesForModal'));
    }

    /**
     * Memproses pesanan dari form checkout.
     */
    public function placeOrder(Request $request)
    {
        $validated = $request->validate([
            'post_id' => 'required|exists:posts,id',
            'shipping_address_combined' => 'required|string|min:10', // Ambil alamat gabungan
            'shipping_option' => 'required|string',
        ]);

        $post = Post::findOrFail($validated['post_id']);
        list($courierService, $shippingCost) = explode('|', $validated['shipping_option']);

        $order = Order::create([
            'buyer_id' => Auth::id(),
            'order_number' => 'CMRA-' . strtoupper(Str::random(8)),
            'total_amount' => $post->price + $shippingCost,
            'shipping_cost' => $shippingCost,
            'status' => 'pending', // Status awal: Menunggu Pembayaran
            'shipping_address' => $validated['shipping_address_combined'], // Gunakan alamat gabungan
        ]);

        $order->items()->create([
            'post_id' => $post->id, 'seller_id' => $post->user_id, 'quantity' => 1, 'price' => $post->price,
        ]);

        $order->shipment()->create([
            'courier_service' => $courierService, 'status' => 'processing',
        ]);

        $post->update(['status' => 'sold']);

        // --- PERBAIKAN: Redirect ke halaman sukses ---
        // Kirim object $order ke route 'order.success'
        return redirect()->route('order.success', $order)->with('success', 'Pesanan berhasil dibuat! Segera lakukan pembayaran.');
    }

    /**
     * === BARU: Method untuk menampilkan halaman sukses ===
     * Menerima object Order melalui Route Model Binding.
     */
    public function success(Order $order)
    {
        // Keamanan dasar: Pastikan user yang login adalah pemilik order
        if (Auth::id() !== $order->buyer_id) {
            abort(403, 'Akses ditolak.'); // Tampilkan error 403 jika bukan pemilik
        }

        // Load relasi item dan postnya untuk ditampilkan
        $order->load('items.post');

        // Tampilkan view 'orders.success' dengan data $order
        return view('orders.success', compact('order'));
    }
}