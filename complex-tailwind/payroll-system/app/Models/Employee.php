<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Crypt;

class Employee extends Model
{
    protected $guarded = [];

    protected $casts = [
        'nik' => 'encrypted',
        'base_salary' => 'encrypted',
    ];

    public function payrollRequests(): HasMany
    {
        return $this->hasMany(PayrollRequest::class);
    }

    public function getNikAttribute($value): string
    {
        return Crypt::decryptString($value);
    }

    public function setNikAttribute($value): void
    {
        $this->attributes['nik'] = Crypt::encryptString($value);
    }

    public function getBaseSalaryAttribute($value): float
    {
        return (float) Crypt::decryptString($value);
    }

    public function setBaseSalaryAttribute($value): void
    {
        $this->attributes['base_salary'] = Crypt::encryptString((string) $value);
    }
}