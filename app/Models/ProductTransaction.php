<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductTransaction extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        // Customer info
        'name', 'phone', 'email', 'address', 'city', 'post_code',

        // Product info
        'shoe_id', 'shoe_size', 'quantity',

        // Payment info
        'booking_trx_id', 'sub_total_amount', 'grand_total_amount', 'discount_amount',
        'is_paid', 'promo_code_id', 'proof',

        // Shipping info
        'shipping_method', 'shipping_cost', 'tracking_number', 'status',
    ];

    // ---------------- Relasi ----------------
    public function shoe(): BelongsTo
    {
        return $this->belongsTo(Shoe::class, 'shoe_id');
    }

    public function promoCode(): BelongsTo
    {
        return $this->belongsTo(PromoCode::class, 'promo_code_id');
    }

    // ---------------- Helper ----------------
    public static function generateUniqueTrxId()
    {
        $prefix = 'SSBWA';
        do {
            $randomString = $prefix . mt_rand(1000, 9999);
        } while (self::where('booking_trx_id', $randomString)->exists());

        return $randomString;
    }
}
