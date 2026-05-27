<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
                      ->with('items.menu') // Eager loading biar cepat
                      ->latest()
                      ->get();
                      
        return view('order.index', compact('orders'));
    }
    // Method untuk menampilkan form
    public function form()
    {
        return view('order.form');
    }

    // Method untuk memproses data dari form
    public function store(Request $request)
    {
        // 1. Validasi Input Cerdas
        $validated = $request->validate([
            'order_type' => 'required|in:dine_in,online',
            'table_number' => 'required_if:order_type,dine_in|nullable|string',
            'delivery_address' => 'required_if:order_type,online|nullable|string',
            'notes' => 'nullable|string',
        ]);

        try {
            // 2. Mulai Database Transaction
            DB::beginTransaction();

            // 3. Generate Nomor Struk Unik
            $orderNumber = 'ORD-' . date('Ymd') . '-' . strtoupper(Str::random(4));

            // 4. Hitung Total Harga dari Session
            $cart = session()->get('cart', []); 
            if (!$cart || count($cart) == 0) {
                return back()->with('error', 'Keranjang belanja kosong!');
            }

            $basePrice = 0;
            foreach ($cart as $details) {
                $basePrice += $details['price'] * $details['quantity'];
            }
            
            $deliveryFee = ($validated['order_type'] == 'online') ? 15000 : 0; 
            $totalPrice = $basePrice + $deliveryFee;

            // 5. Simpan ke tabel Induk (orders)
            $order = Order::create([
                'user_id' => Auth::id(),
                'order_number' => $orderNumber,
                'order_type' => $validated['order_type'],
                'table_number' => $validated['table_number'],
                'delivery_address' => $validated['delivery_address'],
                'total_price' => $totalPrice,
                'status' => 'pending', 
                'notes' => $validated['notes'],
            ]);

            // 6. Simpan ke tabel Anak (order_items)
            foreach ($cart as $id => $details) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $id,
                    'quantity' => $details['quantity'],
                    'price' => $details['price'],
                ]);
            } // Nah, di kodemu sebelumnya ada kelebihan kurung kurawal '}' di bawah baris ini

            // 7. Jika semua lancar, permanenkan data ke database
            DB::commit();

            // 8. PENTING: Kosongkan keranjang setelah berhasil bayar
            session()->forget('cart');

            // Arahkan ke halaman riwayat pesanan
            return redirect('/')->with('success', 'Pesanan berhasil dibuat! Nomor Struk: ' . $orderNumber);

        } catch (\Exception $e) {
            // Jika ada error di tengah jalan, batalkan semua perubahan
            DB::rollBack();
            
            // Kembalikan ke halaman form dengan pesan error
            return back()->with('error', 'Terjadi kesalahan saat memproses pesanan: ' . $e->getMessage())->withInput();
        }
    }
}