<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\OrderService;
use App\Models\Shoe;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\StoreCustomerDataRequest;
use App\Http\Requests\StorePaymentRequest;

class OrderController extends Controller
{
    protected $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    // 1️⃣ Simpan order awal
    public function saveOrder(StoreOrderRequest $request, Shoe $shoe)
    {
        $validated = $request->validated();
        $validated['shoe_id'] = $shoe->id;
        $this->orderService->beginOrder($validated);

        return redirect()->route('front.booking');
    }

    // 2️⃣ Tampilkan halaman booking / order summary
    public function booking()
    {
        $data = $this->orderService->getOrderDetails();
        return view('order.order', $data);
    }

    // 3️⃣ Update data customer
    public function customerData()
    {
        $data = $this->orderService->getOrderDetails();
        return view('order.customer_data', $data);
    }

    public function saveCustomerData(StoreCustomerDataRequest $request)
    {
        $validated = $request->validated();
        $this->orderService->updateCustomerData($validated);

        return redirect()->route('front.payment');
    }

    // 4️⃣ Apply promo code via  
    public function applyPromo(Request $request)
    {
        $code = $request->input('promo_code');
        $result = $this->orderService->applyPromoCode($code);

        if (isset($result['error'])) {
            return response()->json(['error' => $result['error']], 400);
        }

        return response()->json([
            'discount' => $result['discount'],
            'grand_total' => $result['grandTotalAmount']
        ]);
    }

    // 5️⃣ Tampilkan halaman payment + generate Snap Token
    public function payment()
    {
        $data = $this->orderService->getOrderDetails();
        // generate Snap token
        $data['snapToken'] = $this->orderService->createPayment($data['orderData']);
        return view('order.payment', $data);
    }

    // 6️⃣ Konfirmasi pembayaran
    public function paymentConfirm(StorePaymentRequest $request)
    {
        $validated = $request->validated();
        $productTransactionId = $this->orderService->paymentConfirm($validated);

        if ($productTransactionId) {
            return redirect()->route('front.order_finished', $productTransactionId);
        }

        return redirect()->route('front.index')->withErrors(['error' => 'Payment failed. Silakan coba lagi.']);
    }

    // 7️⃣ Halaman order selesai
    public function orderFinished($transactionId)
    {
        return view('order.finished', compact('transactionId'));
    }

    public function midtransCallback(Request $request)
{
    $result = $this->orderService->handleMidtransCallback($request->all());

    if (isset($result['error'])) {
        return response()->json($result, 400);
    }

    return response()->json(['message' => 'Callback processed successfully']);
}

}
