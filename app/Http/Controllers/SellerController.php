<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Seller;
use App\Models\Menu;
use App\Models\Order;
use App\Models\DetailOrder;
use App\Models\Payment;
use Illuminate\Support\Facades\Hash;

class SellerController extends Controller 
{
    /* =====================================================
        REGISTER SELLER
    ====================================================== */

    public function showRegisterSeller() {
        return view('seller/registerSeller');
    }

    public function registerSeller(Request $request) {
        $request->validate([
            'nama_seller'   => 'required|string|max:255',
            'alamat_seller' => 'required|string|max:255',
            'telp_seller'   => 'required|string|max:15',
            'email_seller'  => 'required|email|max:255|unique:sellers,email_seller',
            'password_seller' => 'required|min:8|confirmed',
        ]);

        Seller::create([
            'nama_seller' => $request->nama_seller,
            'alamat_seller' => $request->alamat_seller,
            'telp_seller' => $request->telp_seller,
            'email_seller' => $request->email_seller,
            'password_seller' => Hash::make($request->password_seller),
        ]);

        return redirect()->route('loginSeller')
            ->with('success', 'Registrasi berhasil! Silakan login.');
    }


    /* =====================================================
        DASHBOARD SELLER
    ====================================================== */

public function dashboard(Request $request) {
    $sellerId = $request->session()->get('id_seller');

    if (!$sellerId) {
        return redirect()->route('loginSeller')->with('error', 'Silahkan login terlebih dahulu.');
    }

    $seller = Seller::find($sellerId);

    if (!$seller) {
        $request->session()->forget('id_seller');
        return redirect()->route('loginSeller')->with('error', 'Data seller tidak ditemukan. Silahkan login lagi.');
    }

    // Ambil semua pesanan seller (DetailOrder) beserta relasi
    $orders = DetailOrder::with(['menu', 'order.customer', 'payments'])
        ->whereHas('order', function($query) use ($sellerId) {
            $query->where('id_seller', $sellerId);
        })
        ->orderBy('id_detailorder', 'desc')
        ->get();

    return view('seller.DashboardSeller', compact('seller', 'orders'));
}



    /* =====================================================
        PROFILE SELLER
    ====================================================== */

    public function profile() {
        $id = session('id_seller');

        if (!$id) {
            return redirect()->route('loginSeller')->with('error','Silakan login dulu.');
        }

        $seller = Seller::find($id);
        return view('seller.profile', compact('seller'));
    }

    public function editProfile() {
        $seller = Seller::find(session('id_seller'));

        if (!$seller) {
            return redirect()->route('loginSeller')->with('error','Silakan login.');
        }

        return view('seller.edit-profile', compact('seller'));
    }

    public function updateProfile(Request $request) {

        $seller = Seller::find(session('id_seller'));

        $request->validate([
            'nama_seller'   => 'required|max:255',
            'email_seller'  => 'required|email|max:255',
            'telp_seller'   => 'nullable|max:15',
            'alamat_seller' => 'nullable|max:255',
            'foto_seller'   => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        if ($request->hasFile('foto_seller')) {
            $file = $request->file('foto_seller');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('sellers'), $filename);

            if ($seller->foto_seller && file_exists(public_path('sellers/'.$seller->foto_seller))) {
                unlink(public_path('sellers/'.$seller->foto_seller));
            }

            $seller->foto_seller = $filename;
        }

        $seller->nama_seller = $request->nama_seller;
        $seller->email_seller = $request->email_seller;
        $seller->telp_seller = $request->telp_seller;
        $seller->alamat_seller = $request->alamat_seller;

        $seller->save();

        return redirect()->route('seller.profile')
            ->with('success', 'Profil berhasil diperbarui!');
    }


    /* =====================================================
        LOGOUT
    ====================================================== */

   public function logoutSeller(Request $request) {
    $request->session()->forget('id_seller');
    return redirect()->route('loginSeller')->with('success', 'Anda telah logout.');
}


    /* =====================================================
        MENU CRUD
    ====================================================== */

    public function menuList() {
        $seller = Seller::find(session('id_seller'));
        $menus = Menu::where('id_seller', $seller->id_seller)->get();

        return view('seller.menulist', compact('seller','menus'));
    }

    public function addMenu() {
        return view('seller.addmenu');
    }

    public function storeMenu(Request $request) {
        $request->validate([
            'nama_menu' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric',
            'gambar_menu' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $filename = null;

        if ($request->hasFile('gambar_menu')) {
            $img = $request->file('gambar_menu');
            $filename = time().'_'.$img->getClientOriginalName();
            $img->move(public_path('images/menu'), $filename);
        }

        Menu::create([
            'id_seller'  => session('id_seller'),
            'nama_menu'  => $request->nama_menu,
            'harga_menu' => $request->harga,
            'stok_menu'  => $request->stok,
            'gambar_menu'=> $filename,
        ]);

        return redirect()->route('sellerMenu')->with('success','Menu berhasil ditambahkan!');
    }

    public function editMenu($id) {
        $menu = Menu::findOrFail($id);
        return view('seller.editmenu', compact('menu'));
    }

    public function updateMenu(Request $request, $id) {
        $menu = Menu::findOrFail($id);

        $menu->nama_menu  = $request->nama_menu;
        $menu->harga_menu = $request->harga;
        $menu->stok_menu  = $request->stok;

        if ($request->hasFile('gambar_menu')) {
            $img = $request->file('gambar_menu');
            $filename = time().'_'.$img->getClientOriginalName();
            $img->move(public_path('images/menu'), $filename);

            $menu->gambar_menu = $filename;
        }

        $menu->save();

        return redirect()->route('sellerMenu')->with('success','Menu berhasil diperbarui!');
    }

    public function deleteMenu($id) {
        $menu = Menu::findOrFail($id);

        if ($menu->gambar_menu && file_exists(public_path('images/menu/'.$menu->gambar_menu))) {
            unlink(public_path('images/menu/'.$menu->gambar_menu));
        }

        $menu->delete();

        return redirect()->route('sellerMenu')->with('success','Menu berhasil dihapus!');
    }


    /* =====================================================
        PESANAN
    ====================================================== */

    
    public function pembayaranMasuk()
{
    $sellerId = session('id_seller');

    $payments = \App\Models\Payment::whereHas('detailOrder.order', function ($q) use ($sellerId) {
        $q->where('id_seller', $sellerId);
    })->with('detailOrder.menu')->get();

    return view('seller.pembayaran', compact('payments'));
}
public function pesananBaru()
{
    $sellerId = session('id_seller');

    $orders = DetailOrder::with(['order.customer', 'menu', 'payments'])
        ->whereHas('order', function($query) use ($sellerId){
            $query->where('id_seller', $sellerId);
        })
        ->get();

    return view('seller.pesanan_baru', compact('orders'));
}



public function konfirmasiPesanan($id_detailorder)
{
    $detailOrder = DetailOrder::findOrFail($id_detailorder);

    // Update status payment & order
    $payment = $detailOrder->payments()->latest()->first();
    if($payment) {
        $payment->status = 'disetujui';
        $payment->save();
    }

    $detailOrder->order->status_order = 'diproses';
    $detailOrder->order->save();

    // Redirect ke halaman pesanan diproses
    return redirect()->route('seller.pesanan.diproses', $detailOrder->id_detailorder);
}
public function showPesananDiproses($id_detailorder)
{
    // Ambil detail pesanan berdasarkan id
    $pesanan = \App\Models\DetailOrder::with(['menu', 'order.customer'])
        ->where('id_detailorder', $id_detailorder)
        ->get(); // gunakan get() supaya menjadi collection untuk @forelse

    // Kirim ke view
    return view('seller.pesanan_diproses', compact('pesanan'));
}



// Menampilkan semua pesanan yang sedang diproses untuk seller
public function statusPesanan()
{
    $sellerId = session('id_seller');

    if (!$sellerId) {
        return redirect()->route('loginSeller')->with('error', 'Silakan login dulu.');
    }

    $pesanan = DetailOrder::with(['menu', 'order.customer'])
        ->whereHas('order', function($query) use ($sellerId) {
            $query->where('id_seller', $sellerId)
                  ->where('status_order', 'diproses');
        })
        ->orderBy('id_detailorder', 'desc')
        ->get();

    return view('seller.pesanan_diproses', compact('pesanan'));
}


// Update pesanan menjadi selesai
// Pesanan diproses
public function pesananDiproses()
{
    $sellerId = session('id_seller');

    $pesanan = DetailOrder::with(['menu', 'order.customer'])
        ->whereHas('order', function($q) use ($sellerId) {
            $q->where('id_seller', $sellerId)
              ->where('status_order', 'diproses');
        })
        ->get();

    return view('seller.pesanan_diproses', compact('pesanan'));
}

// Pesanan selesai
public function pesananSelesaiView()
{
    $sellerId = session('id_seller');

    $pesanan = DetailOrder::with(['menu', 'order.customer'])
        ->whereHas('order', function($q) use ($sellerId) {
            $q->where('id_seller', $sellerId)
              ->where('status_order', 'selesai');
        })
        ->get();

    return view('seller.pesanan_selesai', compact('pesanan'));
}

// Tandai pesanan selesai
public function pesananSelesai($id_detailorder)
{
    $detailOrder = DetailOrder::with('order')->findOrFail($id_detailorder);

    if ($detailOrder->order) {
        $detailOrder->order->status_order = 'selesai';
        $detailOrder->order->save();
    }

    // Redirect ke halaman pesanan selesai
    return redirect()->route('seller.pesanan.selesai.view')
                     ->with('success', 'Pesanan berhasil diselesaikan.');
}



   
public function paymentSetting()
{
    $sellerId = session('id_seller');

    if (!$sellerId) {
        return redirect()->route('loginSeller')
            ->with('error', 'Silakan login dulu.');
    }

    $seller = Seller::find($sellerId);

    return view('seller.payment_setting', compact('seller'));
}

public function savePaymentSetting(Request $request)
{
    $request->validate([
        'nama_bank'   => 'required|string',
        'no_rekening' => 'required|string',
        'atas_nama'   => 'required|string',
        'qris_image'  => 'nullable|image|mimes:png,jpg,jpeg|max:2048'
    ]);

    $seller = Seller::find(session('id_seller'));

    if ($request->hasFile('qris_image')) {
        $file = $request->file('qris_image');
        $filename = time().'_'.$file->getClientOriginalName();
        $file->move(public_path('qris'), $filename);
        $seller->qris_image = $filename;
    }

    $seller->update([
        'nama_bank'   => $request->nama_bank,
        'no_rekening' => $request->no_rekening,
        'atas_nama'   => $request->atas_nama
    ]);

    return back()->with('success', 'Metode pembayaran berhasil disimpan');
}
}
