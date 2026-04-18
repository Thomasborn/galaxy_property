<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations;

class PaymentProof extends Model
{
    protected $guarded = [];

    public function payrollRequest(): Relations\BelongsTo
    {
        return $this->belongsTo(PayrollRequest::class);
    }
}