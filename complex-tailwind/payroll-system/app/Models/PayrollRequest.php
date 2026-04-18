<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations;

class PayrollRequest extends Model
{
    protected $guarded = [];

    protected $casts = [
        'status' => 'string',
        'approved_at' => 'datetime',
        'paid_at' => 'datetime',
    ];

    public function employee(): Relations\BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function createdBy(): Relations\BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approvedBy(): Relations\BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function paidBy(): Relations\BelongsTo
    {
        return $this->belongsTo(User::class, 'paid_by');
    }

    public function paymentProofs(): Relations\HasMany
    {
        return $this->hasMany(PaymentProof::class);
    }
}