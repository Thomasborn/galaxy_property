<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\PayrollRequest;
use App\Models\PaymentProof;
use App\Models\ActivityLog;
use App\Repositories\PayrollRequestRepository;
use Clamav\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;

class PayrollService
{
    protected $repository;
    protected $clamav;

    public function __construct(PayrollRequestRepository $repository, Validator $clamav)
    {
        $this->repository = $repository;
        $this->clamav = $clamav;
    }

    public function calculatePphTax(float $salary, float $bonus): array
    {
        $total = $salary + $bonus;
        $pphRate = match (true) {
            $total <= 5000000 => 0.05,
            $total <= 20000000 => 0.10,
            default => 0.15,
        };
        $pphTax = $total * $pphRate;
        $netSalary = $total - $pphTax;

        return [
            'pph_tax' => $pphTax,
            'net_salary' => $netSalary,
        ];
    }

    public function createPayrollRequest(array $data, int $userId, int $employeeId): PayrollRequest
    {
        $employee = Employee::findOrFail($employeeId);
        $calculation = $this->calculatePphTax($data['salary'], $data['bonus']);
        $payrollData = array_merge($data, [
            'employee_id' => $employeeId,
            'created_by' => $userId,
            'pph_tax' => $calculation['pph_tax'],
            'net_salary' => $calculation['net_salary'],
        ]);

        $payroll = $this->repository->create($payrollData);
        ActivityLog::create([
            'user_id' => $userId,
            'action' => 'create_payroll',
            'data' => ['payroll_id' => $payroll->id, 'employee_id' => $employeeId],
            'ip_address' => request()->ip(),
        ]);
        Log::info('Payroll request created', ['id' => $payroll->id, 'user_id' => $userId]);

        return $payroll;
    }

    public function approvePayroll(PayrollRequest $payroll, int $userId): void
    {
        $this->repository->update($payroll, [
            'status' => 'approved',
            'approved_by' => $userId,
            'approved_at' => now(),
        ]);
        ActivityLog::create([
            'user_id' => $userId,
            'action' => 'approve_payroll',
            'data' => ['payroll_id' => $payroll->id],
            'ip_address' => request()->ip(),
        ]);
        Log::info('Payroll request approved', ['id' => $payroll->id, 'approved_by' => $userId]);
    }

    public function rejectPayroll(PayrollRequest $payroll, int $userId): void
    {
        $this->repository->update($payroll, ['status' => 'rejected']);
        ActivityLog::create([
            'user_id' => $userId,
            'action' => 'reject_payroll',
            'data' => ['payroll_id' => $payroll->id],
            'ip_address' => request()->ip(),
        ]);
        Log::info('Payroll request rejected', ['id' => $payroll->id, 'rejected_by' => $userId]);
    }

    public function processPayment(PayrollRequest $payroll, array $file, int $userId): void
    {
        // Scan file for malware
        $filePath = $file['proof']->getPath();
        if (!$this->clamav->scan($filePath)) {
            throw new \Exception('File contains malware.');
        }

        $path = Storage::putFile('payment_proofs', $file['proof']);
        $fileHash = Hash::make(Storage::get($path));
        $payroll->paymentProofs()->create([
            'file_path' => $path,
            'file_hash' => $fileHash,
        ]);

        $this->repository->update($payroll, [
            'status' => 'paid',
            'paid_by' => $userId,
            'paid_at' => now(),
        ]);

        ActivityLog::create([
            'user_id' => $userId,
            'action' => 'process_payment',
            'data' => ['payroll_id' => $payroll->id, 'file_path' => $path],
            'ip_address' => request()->ip(),
        ]);
        Log::info('Payment processed', ['payroll_id' => $payroll->id, 'paid_by' => $userId]);
    }
}