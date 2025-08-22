<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShoeSize extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['size', 'shoe_id'];
    public function shoe(): BelongsTo
    {
        return $this->belongsTo(Shoe::class);
    }
    
}
