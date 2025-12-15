<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Order;
use Carbon\Carbon;

class CustomerController extends Controller
{
    // ===========================
    // DASHBOARD CUSTOMER
    // ===========================
   public function dashboard()
{
    $customerId = session('id_customer');

    if (!$customerId) {
        return redirect('/login')->with('error', 'Silakan login terlebih dahulu!');
    }

    $menus = Menu::all();

    // Ambil semua order customer beserta detail dan payments
    $orders = Order::with(['detailOrders.menu', 'detailOrders.payments'])
        ->where('id_customer', $customerId)
        ->orderBy('tanggal_order', 'desc')
        ->get();

    return view('customer.DashboardCustomer', compact('menus', 'orders'));
}


    // ===========================
    // PILIH MENU
    // ===========================
    public function pilihMenu()
    {
        $menus = Menu::orderBy('created_at', 'desc')->get();
        return view('customer.pilih_menu', compact('menus'));
    }

    // ===========================
    // DETAIL MENU
    // ===========================
    public function detailMenu($id_menu)
    {
        $menu = Menu::findOrFail($id_menu);
        return view('customer.detail_menu', compact('menu'));
    }

    // ===========================
    // PROSES PESAN MENU
    // ===========================
    public function pesanMenu(Request $request, $id_menu)
    {
        $customerId = session('id_customer');

        if (!$customerId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu!');
        }

        $request->validate([
            'jumlah'  => 'required|integer|min:1',
            'alamat'  => 'required|string|max:255'
        ]);

        $menu = Menu::findOrFail($id_menu);

        $total = $menu->harga_menu * $request->jumlah;

        $order = Order::create([
            'id_customer'       => $customerId,
            'id_menu'           => $menu->id_menu,
            'id_seller'         => $menu->id_seller,
            'jumlah'            => $request->jumlah,
            'alamat'            => $request->alamat,
            'total_harga'       => $total,
            'biaya_pengiriman'  => 10000,
            'biaya_layanan'     => 500,
            'total_keseluruhan' => $total + 10000 + 500,
            'tanggal_order'     => Carbon::now(),
            'status_order'      => 'pending'
        ]);
        // 2️⃣ WAJIB: BUAT DETAIL ORDER
    \App\Models\DetailOrder::create([
        'id_order'      => $order->id_order,
        'id_menu'       => $menu->id_menu,
        'total_orderan' => $order->total_keseluruhan,
    ]);

        // Kurangi stok menu
        if (!is_null($menu->stok_menu)) {
            $menu->stok_menu -= $request->jumlah;
            $menu->save();
        }

        return redirect()->route('customer.detailOrder', $order->id_order)
            ->with('success', 'Pesanan berhasil dibuat!');
    }

    // ===========================
    // LIST ORDER CUSTOMER
    // ===========================
    public function listOrder()
    {
        $customerId = session('id_customer');

        if (!$customerId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu!');
        }

        $orders = Order::with('menu', 'seller')
            ->where('id_customer', $customerId)
            ->orderBy('id_order', 'desc')
            ->get();

        $grandTotal = $orders->sum('total_keseluruhan');

        return view('customer.list_order', compact('orders', 'grandTotal'));
    }
    public function deleteOrder($id_order)
{
    $order = \App\Models\Order::findOrFail($id_order);
    $customerId = session('id_customer');

    if ($order->id_customer != $customerId) {
        return redirect()->back()->with('error', 'Tidak bisa menghapus pesanan orang lain!');
    }

    // Kembalikan stok menu
    if (!is_null($order->menu->stok_menu)) {
        $order->menu->stok_menu += $order->jumlah;
        $order->menu->save();
    }

    $order->delete();

    return redirect()->route('customer.pesanan')->with('success', 'Pesanan berhasil dihapus.');
}

    // ===========================
    // HALAMAN CHECKOUT
    // ===========================
    public function showCheckout()
    {
        $customerId = session('id_customer');

        if (!$customerId) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu!');
        }

        $orders = Order::where('id_customer', $customerId)
            ->where('status_order', 'pending')
            ->get();

        $grandTotal = $orders->sum('total_keseluruhan');

        return view('customer.checkout', compact('orders', 'grandTotal'));
    }

    // ===========================
    // PROSES CHECKOUT
    // ===========================
    public function checkout(Request $request)
{
    $request->validate([
        'metode_pembayaran' => 'required|in:cash,transfer,qris'
    ]);

    $customerId = session('id_customer');

    $orders = Order::where('id_customer', $customerId)
        ->where('status_order', 'pending')
        ->get();

    foreach ($orders as $order) {
        foreach ($order->detailOrders as $detail) {
            \App\Models\Payment::create([
                'id_detailorder' => $detail->id_detailorder,
                'metode_pemb'    => $request->metode_pembayaran,
                'total_harga'    => $detail->subtotal,
                'ongkos_kirim'   => $order->biaya_pengiriman,
                'status'         => 'menunggu'
            ]);
        }
    }

    return redirect()->route('customer.pembayaran')
        ->with('success','Silakan selesaikan pembayaran.');
}

    // ===========================
    // DETAIL ORDER
    // ===========================
   public function detailOrder($id_order)
{
    $order = Order::with(['menu', 'seller', 'detailOrders.payments'])->findOrFail($id_order);
    return view('customer.detail_order', compact('order'));
}



    // ===========================
    // DAFTAR PESANAN
    // ===========================
    public function pesanan()
    {
        $customerId = session('id_customer');

        $orders = Order::where('id_customer', $customerId)->get();

        return view('customer.pesanan', compact('orders'));
    }
    public function pembayaran()
{
    $customerId = session('id_customer');

    if (!$customerId) {
        return redirect('/login')->with('error', 'Silakan login terlebih dahulu!');
    }

    // Ambil semua detail order customer beserta menu, seller, dan payments
    $detailOrders = \App\Models\DetailOrder::with(['menu', 'order.seller', 'payments'])
        ->whereHas('order', function($query) use ($customerId) {
            $query->where('id_customer', $customerId);
        })
        ->orderBy('id_detailorder', 'desc')
        ->get();

    return view('customer.pembayaran', compact('detailOrders'));
}

public function statusPesanan()
{
    $customerId = session('id_customer');

    if (!$customerId) {
        return redirect('/login')->with('error', 'Silakan login terlebih dahulu!');
    }

    $orders = Order::with(['detailOrders.menu', 'detailOrders.payments'])
        ->where('id_customer', $customerId)
        ->orderBy('tanggal_order', 'desc')
        ->get();

    return view('customer.status_pesanan', compact('orders'));
}
public function profile()
{
    $customerId = session('id_customer');
    $customer = \App\Models\Customer::findOrFail($customerId);
    return view('customer.profile', compact('customer')); // gunakan profile.blade.php
}


public function editProfile() {
    // Ambil customer dari session
    $customerId = session('id_customer');
    if (!$customerId) {
        abort(403, 'Customer belum login.');
    }

    $customer = \App\Models\Customer::find($customerId);

    if (!$customer) {
        abort(404, 'Customer tidak ditemukan.');
    }

    return view('customer.edit_profile', compact('customer'));
}

public function updateProfile(Request $request)
{
    $customerId = session('id_customer');
    $customer = \App\Models\Customer::findOrFail($customerId);

    $request->validate([
        'nama_customer' => 'required|string|max:255',
        'email_customer' => 'required|email|max:255|unique:customers,email_customer,'.$customer->id_customer.',id_customer',
        'telp_customer' => 'required|string|max:20',
        'alamat_customer' => 'required|string|max:255',
        'foto_customer' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
    ]);

    if ($request->hasFile('foto_customer')) {
        $file = $request->file('foto_customer');
        $filename = time().'_'.$file->getClientOriginalName();
        $file->move(public_path('customers'), $filename);
        $customer->foto_customer = $filename;
    }

    $customer->nama_customer = $request->nama_customer;
    $customer->email_customer = $request->email_customer;
    $customer->telp_customer = $request->telp_customer;
    $customer->alamat_customer = $request->alamat_customer;
    $customer->save();

    return redirect()->route('customer.profile')->with('success', 'Profil berhasil diperbarui!');
}


}  