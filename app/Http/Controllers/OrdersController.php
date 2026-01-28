<?php

namespace App\Http\Controllers;

use App\Models\OrderModel;
use App\Models\DiamondPackage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Midtrans\Notification;
use Midtrans\Config;
use App\Models\AdminNotification;
use Illuminate\Support\Facades\Mail;
use App\Models\PaymentModel;
use App\Mail\QrisPaymentMail;

class OrdersController extends Controller
{
    public function index(){
        $orders = OrderModel::all();
        return view('operator.pesanan', compact('orders'));
    }

    public function pesanan() {
    $packages = DiamondPackage::all(); 
    return view('user.tambah_pesanan', compact('packages'));
}

    public function checkout(Request $request)
{
    $request->validate([
        'player_id' => 'required|string',
        'server_id' => 'required|string',
        'email_pelanggan' => 'required|string',
        'diamond_package_id' => 'required|exists:diamond_packages,id',
    ]);

    $diamond = DiamondPackage::findOrFail($request->diamond_package_id);
    // Tambahkan pengecekan harga
    if (is_null($diamond->harga)) {
        return redirect()->back()->withErrors('Harga paket tidak tersedia.');
    }
    $order = OrderModel::create([
        'id' => $request->id,
        'player_id' => $request->player_id,
        'server_id' => $request->server_id,
        'email_pelanggan' => $request->email_pelanggan,
        'diamond_package_id' => $request->diamond_package_id,
        'total_harga' => $diamond->harga,
        'status' => 'Pending',
    ]);

    Config::$serverKey = config('services.midtrans.server_key');
    Config::$clientKey = config('services.midtrans.client_key');  
    Config::$isProduction = config('services.midtrans.is_production');
    Config::$isSanitized = config('services.midtrans.is_sanitized');
    Config::$is3ds = config('services.midtrans.is_3ds');

    if ($order->midtrans_token) {
    $snapToken = $order->midtrans_token;
    } else {
    $orderId = (string) $order->id;
    $params = [
        'transaction_details' => [
            'order_id' => $order->id . '-' . time(),
            'gross_amount' => (int) $order->total_harga,
        ],
        'customer_details' => [
            'email' => $order->email_pelanggan,
        ],
        'notification_url' => route('midtrans.callback'),
    ];

    $snapToken = \Midtrans\Snap::getSnapToken($params);
    $order->snap_token = $snapToken;
    $order->save();
    $pemesanan = OrderModel::with('diamondPackage')->findOrFail($order->id);

    return redirect()->route('detail_pesanan', ['id' => $order->id])
    ->with(compact('snapToken', 'pemesanan'))
    ->with('success', 'Order berhasil ditambahkan.');

}
}
    public function show($id)
{
    $pemesanan = OrderModel::with('diamondPackage')->findOrFail($id);

    Config::$serverKey = config('services.midtrans.server_key');
    Config::$clientKey = config('services.midtrans.client_key');
    Config::$isProduction = config('services.midtrans.is_production');
    Config::$isSanitized = config('services.midtrans.is_sanitized');
    Config::$is3ds = config('services.midtrans.is_3ds');

    $params = [
        'transaction_details' => [
            'order_id' => $pemesanan->id . '-' . time(),
            'gross_amount' => $pemesanan->total_harga,
        ],
        'customer_details' => [
            'email' => $pemesanan->email_pelanggan,
        ],
    ];

    $snapToken = \Midtrans\Snap::getSnapToken($params);
    $pemesanan->snap_token = $snapToken;
    $pemesanan->save();

    return view('user.detail_pesanan', compact('snapToken', 'pemesanan'));
}
    public function edit_pesanan($id)
    {
    $packages = OrderModel::findOrFail($id);
    $diamondPackages = DiamondPackage::all();
    return view('operator.edit_pesanan', compact('packages', 'diamondPackages'));
    }
    public function update_pesanan(Request $request, $id)
{
    $request->validate([
        'player_id' => 'required|string',
        'server_id' => 'required|string',
        'email_pelanggan' => 'required|email',
        'diamond_package_id' => 'required|exists:diamond_packages,id',
        'status' => 'required|string',
    ]);

    $order = OrderModel::findOrFail($id);
    $order->update([
        'player_id' => $request->player_id,
        'server_id' => $request->server_id,
        'email_pelanggan' => $request->email_pelanggan,
        'diamond_package_id' => $request->diamond_package_id,
        'status' => $request->status,
    ]);

    return redirect('/pesanan')->with('success', 'Pesanan berhasil diperbarui.');
}

   public function callback(Request $request)
{
    $serverKey = config('midtrans.server_key');
    $hashed = hash("sha512", $request->order_id.$request->status.$request->gross_amount.$serverKey);

    if($request->transaction_status == 'capture'){
        $order = OrderModel::find($request->order_id);
        $order->update(['status' => 'Completed']);
    }
}
    public function hapus_pesanan($id){
    $order = OrderModel::findOrFail($id);
    $order->delete();

    return redirect('/pesanan')->with('success', 'Pesanan berhasil dihapus.');
}

  
}
