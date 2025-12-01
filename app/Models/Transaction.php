<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Traits\HasUuid;

class Transaction extends Model
{
    use HasFactory;
    use HasUuid;

    protected $fillable = [
        'account_id',
        'type',
        'amount',
        'transaction_date',
        'balance_after',
        'description',
        'duration_months',
        'interest_earned',
        'notes',
    ];

    protected $casts = [
        'transaction_date' => 'datetime',
    ];

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }
}
