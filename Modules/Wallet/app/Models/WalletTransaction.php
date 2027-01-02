<?php

namespace Modules\Wallet\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Bidding\Models\AuctionDeposit;
use Modules\Payments\Models\Invoice;

class WalletTransaction extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'wallet_id',
        'reference_number',
        'type',
        'amount',
        'status',
        'auction_deposit_id',
        'invoice_id',
        'reversal_of_id',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'created_at' => 'datetime',
        ];
    }

    public function wallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class);
    }

    public function auctionDeposit(): BelongsTo
    {
        return $this->belongsTo(
            AuctionDeposit::class,
            'auction_deposit_id'
        );
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function originalTransaction(): BelongsTo
    {
        return $this->belongsTo(
            WalletTransaction::class,
            'reversal_of_id'
        );
    }

    public function reversals(): HasMany
    {
        return $this->hasMany(
            WalletTransaction::class,
            'reversal_of_id'
        );
    }
}
