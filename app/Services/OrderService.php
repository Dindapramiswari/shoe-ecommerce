<?php

namespace App\Services;

use App\Models\ProductTransaction;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use App\Repositories\Contracts\ShoeRepositoryInterface;
use App\Repositories\Contracts\OrderRepositoryInterface;
use App\Repositories\Contracts\PromoCodeRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Midtrans\Snap;
use Midtrans\Config;

class OrderService
{
    protected $categoryRepository;
    protected $shoeRepository;
    protected $orderRepository;
    protected $promoCodeRepository;

    public function __construct(
        CategoryRepositoryInterface $categoryRepository,
        ShoeRepositoryInterface $shoeRepository,
        OrderRepositoryInterface $orderRepository,
        PromoCodeRepositoryInterface $promoCodeRepository
    ) {
        $this->categoryRepository = $categoryRepository;
        $this->shoeRepository = $shoeRepository;
        $this->orderRepository = $orderRepository;
        $this->promoCodeRepository = $promoCodeRepository;
    }

    // 1️⃣ Simpan order awal ke session (size, quantity, shoe_id)
    public function beginOrder(array $data)
    {
        $orderData = [
            'shoe_size' => $data['shoe_size'],
            'size_id' => $data['size_id'],
            'shoe_id' => $data['shoe_id'],
            'quantity' => $data['quantity'] ?? 1,
        ];
        $this->orderRepository->saveToSession($orderData);
    }

    // 2️⃣ Ambil detail order dari session
    public function getOrderDetails()
    {
        $orderData = $this->orderRepository->getOrderDataFromSession();
        $shoe = $this->shoeRepository->find($orderData['shoe_id']);
        $quantity = $orderData['quantity'] ?? 1;

        $subTotalAmount = $shoe->price * $quantity;
        $taxRate = 0.11;
        $totalTax = $subTotalAmount * $taxRate;
        $grandTotalAmount = $subTotalAmount + $totalTax;

        $orderData['sub_total_amount'] = $subTotalAmount;
        $orderData['total_tax'] = $totalTax;
        $orderData['grand_total_amount'] = $grandTotalAmount;
        $orderData['total_discount_amount'] = 0;

        return compact('orderData', 'shoe');
    }

    // 3️⃣ Terapkan promo code
    public function applyPromoCode(string $code)
    {
        $orderData = $this->orderRepository->getOrderDataFromSession();
        $subTotalAmount = $orderData['sub_total_amount'] ?? 0;

        $promo = $this->promoCodeRepository->findByCode($code);
        if (!$promo) {
            return ['error' => 'Kode promo tidak tersedia'];
        }

        $discount = $promo->discount_amount;
        $grandTotalAmount = $subTotalAmount + ($orderData['total_tax'] ?? 0) - $discount;
        if ($grandTotalAmount < 0) $grandTotalAmount = 0;

        $orderData['promo_code_id'] = $promo->id;
        $orderData['total_discount_amount'] = $discount;
        $orderData['grand_total_amount'] = $grandTotalAmount;

        $this->orderRepository->updateSessionData($orderData);

        return compact('grandTotalAmount', 'discount');
    }

    // 4️⃣ Update data customer sebelum checkout
    public function updateCustomerData(array $data)
    {
        $this->orderRepository->updateSessionData($data);
    }

    // 5️⃣ Generate Snap Token Midtrans
    public function createPayment(array $orderData)
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;

        $transactionDetails = [
            'order_id' => $orderData['booking_trx_id'] ?? ProductTransaction::generateUniqueTrxId(),
            'gross_amount' => $orderData['grand_total_amount'] ?? 0,
        ];

        $customerDetails = [
            'first_name' => $orderData['name'] ?? 'Customer',
            'email' => $orderData['email'] ?? 'customer@example.com',
            'phone' => $orderData['phone'] ?? '0000000000',
            'billing_address' => [
                'address' => $orderData['address'] ?? '-',
                'city' => $orderData['city'] ?? '-',
                'postal_code' => $orderData['post_code'] ?? '00000',
            ],
        ];

        $params = [
            'transaction_details' => $transactionDetails,
            'customer_details' => $customerDetails,
        ];

        return Snap::getSnapToken($params);
    }

    // 6️⃣ Simpan transaksi final setelah bayar
    public function paymentConfirm(array $validated)
    {
        $orderData = $this->orderRepository->getOrderDataFromSession();
        $productTransactionId = null;

        try {
            DB::transaction(function() use($validated, &$productTransactionId, $orderData) {

                if (isset($validated['proof'])) {
                    $proofPath = $validated['proof']->store('proofs', 'public');
                    $validated['proof'] = $proofPath;
                }

                $validated = array_merge($validated, [
                    'name'=> $orderData['name'] ?? '',
                    'email'=> $orderData['email'] ?? '',
                    'phone'=> $orderData['phone'] ?? '',
                    'address'=> $orderData['address'] ?? '',
                    'post_code'=> $orderData['post_code'] ?? '',
                    'city'=> $orderData['city'] ?? '',
                    'quantity'=> $orderData['quantity'] ?? 1,
                    'sub_total_amount'=> $orderData['sub_total_amount'] ?? 0,
                    'grand_total_amount'=> $orderData['grand_total_amount'] ?? 0,
                    'discount_amount'=> $orderData['total_discount_amount'] ?? 0,
                    'promo_code_id'=> $orderData['promo_code_id'] ?? null,
                    'shoe_id'=> $orderData['shoe_id'] ?? null,
                    'shoe_size'=> $orderData['shoe_size'] ?? '',
                    'is_paid'=> true,
                    'booking_trx_id'=> ProductTransaction::generateUniqueTrxId(),
                ]);

                $newTransaction = $this->orderRepository->createTransaction($validated);
                $productTransactionId = $newTransaction->id;
            });

        } catch (\Exception $e) {
            Log::error('Error in payment transaction: ' . $e->getMessage());
            session()->flash('error', $e->getMessage());
            return null;
        }

        return $productTransactionId;
    }

    // 7️⃣ Handle callback Midtrans (update status)
    public function handleMidtransCallback(array $notification)
    {
        $orderId = $notification['order_id'] ?? null;
        $transactionStatus = $notification['transaction_status'] ?? null;
        $fraudStatus = $notification['fraud_status'] ?? null;

        if (!$orderId) return ['error' => 'Order ID not found in callback'];

        $order = ProductTransaction::where('booking_trx_id', $orderId)->first();
        if (!$order) return ['error' => 'Order not found'];

        // Update status sesuai Midtrans
        if ($transactionStatus === 'capture') {
            $order->status = ($fraudStatus === 'challenge') ? 'processing' : 'paid';
        } elseif ($transactionStatus === 'settlement') {
            $order->status = 'paid';
        } elseif ($transactionStatus === 'pending') {
            $order->status = 'pending';
        } elseif (in_array($transactionStatus, ['deny','expire','cancel'])) {
            $order->status = 'cancelled';
        }

        $order->save();
        return ['success' => true];
    }
}
