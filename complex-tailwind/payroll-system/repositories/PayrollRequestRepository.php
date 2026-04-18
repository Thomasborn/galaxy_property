<?php

namespace App\Repositories;

use App\Models\PayrollRequest;
use Illuminate\Database\Eloquent\Collection;

class PayrollRequestRepository
{
    public function create(array $data): PayrollRequest
    {
        return PayrollRequest::create($data);
    }

    public function findById(int $id): ?PayrollRequest
    {
        return PayrollRequest::with(['employee', 'createdBy', 'approvedBy', 'paidBy', 'paymentProofs'])->findOrFail($id);
    }

    public function update(PayrollRequest $payroll, array $data): bool
    {
        return $payroll->update($data);
    }

    public function getAllForUser(int $userId, array $roles): Collection
    {
        return PayrollRequest::query()
            ->when(in_array('Finance', $roles), fn($q) => $q->where('created_by', $userId)->orWhere('status', 'approved'))
            ->when(in_array('Manager', $roles), fn($q) => $q->where('status', 'pending'))
            ->when(in_array('Director', $roles), fn($q) => $q->where('status', 'paid'))
            ->with(['employee', 'createdBy', 'approvedBy', 'paidBy'])
            ->get();
    }
}