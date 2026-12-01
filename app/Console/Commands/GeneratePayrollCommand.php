<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Http\Controllers\PayrollController;
use App\Models\EmployeeRegistration;

class GeneratePayrollCommand extends Command
{
    /**
     * Command name
     */
    protected $signature = 'payroll:generate';

    /**
     * Description
     */
    protected $description = 'Generate monthly payroll automatically for all employees';

    /**
     * Execute command
     */
    public function handle()
    {
        $this->info('Payroll generation started...');

        $employees = EmployeeRegistration::all();

        foreach ($employees as $employee) {

            try {

                app(PayrollController::class)
                    ->autoGeneratePayroll($employee->id);

                $this->info("Payroll generated for Employee ID: {$employee->id}");

            } catch (\Exception $e) {

                $this->error("Failed for Employee ID {$employee->id}: " . $e->getMessage());
            }
        }

        $this->info('Payroll generation completed.');
    }
}