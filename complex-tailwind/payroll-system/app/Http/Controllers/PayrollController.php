<?php

namespace App\Http\Controllers;

use App\Exports\PayrollExport;
use App\Models\Employee;
use App\Models\PayrollRequest;
use App\Notifications\PayrollStatusUpdated;
use App\Services\PayrollService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Cache;

class PayrollController extends Controller
{
    protected $payrollService;

    public function __construct(PayrollService $payrollService)
    {
        $this->payrollService = $payrollService;
        $this->middleware(['auth', 'verified', 'two-factor']);
        $this->middleware('permission:create-payroll')->only(['create', 'store']);
        $this->middleware('permission:approve-payroll')->only(['approve', 'reject']);
        $this->middleware('permission:process-payroll')->only(['showPaymentForm', 'process']);
        $this->middleware('throttle:60,1')->except('index');
    }

    public function index(): \Illuminate\Contracts\Support\Renderable
    {
        $payrolls = Cache::remember('payrolls_user_' . Auth::id(), 300, function () {
            return $this->payrollService->repository->getAllForUser(Auth::id(), Auth::user()->roles->pluck('name')->toArray());
        });
        return view('payroll_requests.index', ['payrolls' => $payrolls]);
    }

    public function create(): \Illuminate\Contracts\Support\Renderable
    {
        $employees = Employee::select(['id', 'name'])->get();
        return view('payroll_requests.create', compact('employees'));
    }

    public function calculate(Request $request): \Illuminate\Http\RedirectResponse|\Illuminate\Contracts\Support\Renderable
    {
        $data = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'salary' => 'required|numeric|min:0',
            'bonus' => 'required|numeric|min:0',
        ]);

        $calculation = $this->payrollService->calculatePphTax($data['salary'], $data['bonus']);
        return view('payroll_requests.create', array_merge($data, $calculation, [
            'employees' => Employee::select(['id', 'name'])->get(),
        ]));
    }

    public function store(Request $request): \Illuminate\Http\RedirectResponse
    {
        $data = $this->validate([
            'employee_id' => 'required|exists:employees,id',
            'salary' => 'required|numeric|min:0',
            'bonus' => 'required|min:0',
        ]);

        $payroll = $this->payrollService->createPayrollRequest($data, Auth::id(), $data['employee_id']);
        Notification::send(
            User::role('Manager')->get(),
            new PayrollStatusUpdated($payroll)
        );

        return redirect()->route('payroll.index')->with('success', 'Payroll request created successfully.');
    }

    public function approve(PayrollRequest $payroll): \Illuminate\Http\RedirectResponse
    {
        $this->payrollService->approvePayroll($payrollRequest, Auth::id());
        $payroll->createdBy->notify(new PayrollStatusUpdated($payroll));
        return redirect()->route('payroll.index')->with('success', 'Payroll request approved successfully.');
    }

    public function reject(PayrollRequest $payroll): \Illuminate\Http\RedirectResponse
    {
        $this->payrollService->rejectPayroll($payroll, Auth::id());
        $payroll->createdBy->notify(new PayrollStatusUpdated($payroll);
        return redirect()->route('payroll.index')->with('success', 'Payroll request rejected successfully.');
    }

    public function showPaymentForm(PayrollRequest $payroll): \Illuminate\Contracts\Support\Renderable
    {
        return view('payroll_requests.process', compact('payroll'));
    }

    public function process(Request $request, PayrollRequest $payroll): \Illuminate\Http\RedirectResponse
    {
        $data = $request->validate([
            'proof' => 'required|file|mimes:pdf,jpg,png|image|max:2048',
        ]);

        $this->payrollService->processPayment($payroll, $data, Auth::id());
        Notification::send(
            User::role('Director')->get(),
            new PayrollStatusUpdated($payroll)
        );

        return redirect()->route('payroll.index')->with('success', 'Payment processed successfully.');
    }

    public function export(): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        $this->middleware('permission:export-payroll');
        return Excel::download(new PayrollExport(), 'payroll_report_'.xlsx');
    }
}