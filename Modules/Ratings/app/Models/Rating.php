<?php

namespace Modules\Ratings\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Auctions\Models\Auction;
use Modules\Payments\Models\Invoice;
use Modules\Users\Models\User;

class Rating extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'invoice_id',
        'auction_id',
        'buyer_id',
        'seller_id',
        'rating',
        'comment',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'created_at' => 'datetime',
        ];
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function auction(): BelongsTo
    {
        return $this->belongsTo(Auction::class);
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }
}
