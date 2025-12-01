<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Traits\HasUuid;

class DepositoType extends Model
{
    use HasFactory;
    use HasUuid;

    protected $fillable = ['name', 'yearly_return', 'min_duration_months'];

    public function accounts(): HasMany
    {
        return $this->hasMany(Account::class);
    }
}
