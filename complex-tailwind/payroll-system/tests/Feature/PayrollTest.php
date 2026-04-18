<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\PayrollRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PayrollTest extends TestCase
{
    use RefreshDatabase;

    protected $financeUser;
    protected $managerUser;
    protected $employee;

    protected function setUp(): void
    {
        parent::setUp();

        // Fake storage for file uploads
        Storage::fake('public');

        // Create permissions
        $permissions = [
            'create-payroll',
            'approve-payroll',
            'process-payroll',
            'export-payroll',
        ];
        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        // Create roles and assign permissions
        $financeRole = Role::firstOrCreate(['name' => 'Finance', 'guard_name' => 'web']);
        $managerRole = Role::firstOrCreate(['name' => 'Manager', 'guard_name' => 'web']);
        $financeRole->syncPermissions(['create-payroll', 'process-payroll']);
        $managerRole->syncPermissions(['approve-payroll']);

        // Create users
        $this->financeUser = User::factory()->create([
            'name' => 'Alice Finance',
            'email' => 'finance@example.com',
            'password' => bcrypt('password'),
        ])->assignRole('Finance');

        $this->managerUser = User::factory()->create([
            'name' => 'Jane Manager',
            'email' => 'manager@example.com',
            'password' => bcrypt('password'),
        ])->assignRole('Manager');

        // Create employee
        $this->employee = Employee::create([
            'name' => 'Test Employee',
            'email' => 'employee@test.com',
            'nik' => '1234567890123456',
            'base_salary' => 5000000.00,
        ]);
    }

    public function test_user_can_login()
    {
        $response = $this->post('/login', [
            'email' => 'finance@example.com',
            'password' => 'password',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($this->financeUser);
    }

    public function test_login_page_has_tailwind_styles()
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('tailwind');
    }

    public function test_finance_can_create_payroll()
    {
        $response = $this->actingAs($this->financeUser)->post('/payroll/calculate', [
            'employee_id' => $this->employee->id,
            'bonus' => 300000,
        ]);

        $response->assertSessionHas('payroll_data');
        $response->assertRedirect(route('payroll.create'));

        $payrollData = session('payroll_data');
        $this->assertEquals(5000000, $payrollData['salary']);
        $this->assertEquals(300000, $payrollData['bonus']);
        $this->assertEquals(4770000, $payrollData['net_salary']); // Assuming tax calculation
    }

    public function test_finance_can_store_payroll()
    {
        $payrollData = [
            'employee_id' => $this->employee->id,
            'salary' => 5000000,
            'bonus' => 300000,
            'pph_tax' => 530000,
            'net_salary' => 4770000,
        ];

        $response = $this->actingAs($this->financeUser)
            ->withSession(['payroll_data' => $payrollData])
            ->post('/payroll', $payrollData);

        $response->assertRedirect(route('payroll.index'));
        $this->assertDatabaseHas('payroll_requests', [
            'employee_id' => $this->employee->id,
            'created_by' => $this->financeUser->id,
            'net_salary' => 4770000,
            'status' => 'pending',
        ]);
    }

    public function test_manager_can_approve_payroll()
    {
        $payroll = PayrollRequest::create([
            'employee_id' => $this->employee->id,
            'created_by' => $this->financeUser->id,
            'salary' => 5000000,
            'bonus' => 300000,
            'pph_tax' => 530000,
            'net_salary' => 4770000,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->managerUser)->post("/payroll/{$payroll->id}/approve");

        $response->assertRedirect(route('payroll.index'));
        $this->assertDatabaseHas('payroll_requests', [
            'id' => $payroll->id,
            'status' => 'approved',
            'approved_by' => $this->managerUser->id,
        ]);
    }

    public function test_manager_can_reject_payroll()
    {
        $payroll = PayrollRequest::create([
            'employee_id' => $this->employee->id,
            'created_by' => $this->financeUser->id,
            'salary' => 5000000,
            'bonus' => 300000,
            'pph_tax' => 530000,
            'net_salary' => 4770000,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->managerUser)->post("/payroll/{$payroll->id}/reject");

        $response->assertRedirect(route('payroll.index'));
        $this->assertDatabaseHas('payroll_requests', [
            'id' => $payroll->id,
            'status' => 'rejected',
            'approved_by' => $this->managerUser->id,
        ]);
    }

    public function test_finance_can_create_payment_proof()
    {
        $payroll = PayrollRequest::create([
            'employee_id' => $this->employee->id,
            'created_by' => $this->financeUser->id,
            'salary' => 5000000,
            'bonus' => 300000,
            'pph_tax' => 530000,
            'net_salary' => 4770000,
            'status' => 'approved',
        ]);

        $response = $this->actingAs($this->financeUser)->post("/payroll/{$payroll->id}/process", [
            'proof' => UploadedFile::fake()->image('proof.jpg'),
        ]);

        $response->assertRedirect(route('payroll.index'));
        $this->assertDatabaseHas('payment_proofs', [
            'payroll_request_id' => $payroll->id,
        ]);
        $this->assertDatabaseHas('payroll_requests', [
            'id' => $payroll->id,
            'status' => 'paid',
            'paid_by' => $this->financeUser->id,
        ]);
        Storage::disk('public')->assertExists('payment_proofs/proof.jpg');
    }

    public function test_employee_base_salary_is_encrypted()
    {
        $employee = Employee::create([
            'name' => 'Test Employee',
            'email' => 'test@employee.com',
            'nik' => '1234567890123456',
            'base_salary' => 5000000.00,
        ]);

        $this->assertEquals(5000000.00, $employee->base_salary);
        $this->assertNotEquals('5000000.00', \DB::table('employees')->where('id', $employee->id)->value('base_salary')); // Encrypted in DB
    }

    public function test_unauthorized_user_cannot_create_payroll()
    {
        $user = User::factory()->create()->assignRole('Director'); // No create-payroll permission

        $response = $this->actingAs($user)->post('/payroll/calculate', [
            'employee_id' => $this->employee->id,
            'bonus' => 300000,
        ]);

        $response->assertStatus(403); // Forbidden
    }
}
