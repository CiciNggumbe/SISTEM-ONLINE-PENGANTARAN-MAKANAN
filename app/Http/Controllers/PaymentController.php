<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Payment;
use App\Models\DetailOrder;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    // Tampilkan halaman pembayaran untuk satu order (atau list jika mau)
  public function show($id_order)
{
$detailOrder = DetailOrder::with('menu','order')
    ->where('id_order', $id_order)
    ->first();


    if (!$detailOrder) {
        return redirect()->route('customer.listOrder')->with('error', 'Detail pesanan tidak ditemukan.');
    }
    // Ambil payment terakhir untuk order ini, jika ada
    $payment = Payment::where('id_detailorder', $detailOrder->id_detailorder)->latest()->first();

    // Tentukan metode, default 'transfer' jika belum ada payment
    $metode = $payment ? $payment->metode_pemb : 'transfer';


    return view('customer.payment_single', compact('detailOrder', 'metode'));
}



    // Proses pembayaran untuk satu order
 public function processSingle(Request $request, $id_detailorder)
{
    $request->validate([
        'metode_pemb' => 'required|string'
    ]);

    $detailOrder = \App\Models\DetailOrder::findOrFail($id_detailorder);
    $order = $detailOrder->order;
    $order->status_order = 'paid';
    $order->metode_pembayaran = $request->metode_pemb;
    $order->save();

    // Simpan payment record
    $detailOrder->payments()->create([
        'metode_pemb'  => $request->metode_pemb,
        'ongkos_kirim' => $order->biaya_pengiriman ?? 0,
        'total_harga'  => $detailOrder->total_orderan ?? 0,
    ]);

     // Redirect ke halaman upload bukti
    return redirect()->route('customer.payment.showUpload', $id_detailorder)
                     ->with('success', 'Silakan unggah bukti transfer untuk menyelesaikan pembayaran.');
}


    // Jika ingin memproses banyak order sekaligus (checkout semua pending)
   public function processMultiple(Request $request)
{
    $request->validate([
        'metode_pembayaran' => 'required|string'
    ]);

    $customerId = session('id_customer');
    $orders = Order::with('detailOrders')->where('id_customer', $customerId)
                   ->where('status_order', 'pending')
                   ->get();

    DB::transaction(function() use ($orders, $request) {
        foreach ($orders as $order) {
            foreach ($order->detailOrders as $detailOrder) {
                Payment::create([
                    'id_order' => $order->id_order,
                    'id_detailorder' => $detailOrder->id_detailorder,
                    'id_seller' => $detailOrder->id_seller,
                    'metode_pemb' => $request->metode_pembayaran,
                    'ongkos_kirim' => $detailOrder->ongkos_kirim ?? 0,
                    'total_harga' => $detailOrder->total_orderan ?? 0,
                ]);
            }

            $order->update([
                'metode_pembayaran' => $request->metode_pembayaran,
                'status_order' => 'pending_seller'
            ]);
        }
    });

    return redirect()->route('customer.listOrder')->with('success', 'Pembayaran semua order berhasil!');
}
// Tampilkan form upload bukti transfer
public function showUpload($id_detailorder)
{
    $detailOrder = \App\Models\DetailOrder::with('order.seller', 'menu')
        ->findOrFail($id_detailorder);

    // Tentukan metode pembayaran default (misal transfer)
    $metode = $detailOrder->order->metode_pembayaran ?? 'transfer';

    return view('customer.upload_payment', compact('detailOrder', 'metode'));
}

// Proses upload
public function processUpload(Request $request, $id_detailorder)
{
    $request->validate([
        'bukti_transfer' => 'required|image|mimes:jpeg,png,jpg|max:2048', // maksimal 2MB
    ]);

    $detailOrder = \App\Models\DetailOrder::findOrFail($id_detailorder);

    $fileName = time().'_'.$request->bukti_transfer->getClientOriginalName();
    $request->bukti_transfer->move(public_path('bukti_transfer'), $fileName);

    $detailOrder->payments()->create([
        'metode_pemb' => 'transfer',
        'bukti_transfer' => $fileName,
        'status' => 'menunggu',
        'ongkos_kirim' => $detailOrder->order->biaya_pengiriman ?? 0,
        'total_harga' => $detailOrder->total_orderan ?? 0,
    ]);

    // Redirect ke halaman status pesanan
    return redirect()->route('customer.orderStatus', $id_detailorder)
                     ->with('success', 'Bukti transfer berhasil diunggah, tunggu konfirmasi seller.');
}

// Tampilkan status pesanan
public function orderStatus($id_detailorder)
{
    $detailOrder = DetailOrder::with('order.seller', 'menu')->findOrFail($id_detailorder);

    // Ambil payment terakhir
    $payment = $detailOrder->payments()->latest()->first();

    return view('customer.order_status', compact('detailOrder', 'payment'));
}

}
