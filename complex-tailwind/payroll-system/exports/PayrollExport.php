<?php

namespace App\Exports;

use App\Models\PayrollRequest;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class PayrollExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    public function collection(): \Illuminate\Support\Collection
    {
        return PayrollRequest::where('status', 'paid')
            ->with(['employee', 'createdBy', 'approvedBy'])
            ->get()
            ->map(function ($payroll) {
                return [
                    'id' => $payroll->id,
                    'employee' => $payroll->employee->name,
                    'salary' => $payroll->salary,
                    'bonus' => $payroll->bonus,
                    'pph_tax' => $payroll->pph_tax,
                    'net_salary' => $payroll->net_salary,
                    'status' => $payroll->status,
                    'created_by' => $payroll->createdBy->name,
                    'approved_by' => $payroll->approvedBy->name ?? 'N/A',
                    'paid_at' => $payroll->paid_at->format('Y-m-d'),
                ];
            });
    }

    public function headings(): array
    {
        return [
            'ID',
            'Employee Name',
            'Salary',
            'Bonus',
            'PPh21 Tax',
            'Net Salary',
            'Status',
            'Created By',
            'Approved By',
            'Paid At',
        ];
    }
}