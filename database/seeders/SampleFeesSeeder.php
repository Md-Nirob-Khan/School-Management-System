<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Fee;
use App\Models\Student;
use Carbon\Carbon;

class SampleFeesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get test student
        $student = Student::where('email', 'test@example.com')->first();
        
        if (!$student) {
            $this->command->info('Test student not found. Skipping fees seeding.');
            return;
        }

        // Create sample fees
        $feeTypes = ['Monthly', 'Yearly', 'Library', 'Laboratory', 'Sports'];
        $statuses = ['paid', 'unpaid', 'partial'];
        
        for ($i = 0; $i < 8; $i++) {
            $feeType = $feeTypes[array_rand($feeTypes)];
            $amount = rand(50, 500);
            $status = $statuses[array_rand($statuses)];
            
            // Calculate due date (past dates for some fees)
            $dueDate = Carbon::now()->addDays(rand(-30, 60));
            
            // Calculate paid amount based on status
            $paidAmount = 0;
            $paidDate = null;
            
            if ($status === 'paid') {
                $paidAmount = $amount;
                $paidDate = $dueDate->copy()->subDays(rand(1, 10));
            } elseif ($status === 'partial') {
                $paidAmount = rand(10, $amount - 10);
                $paidDate = $dueDate->copy()->subDays(rand(1, 5));
            }
            
            Fee::create([
                'student_id' => $student->id,
                'fee_type' => $feeType,
                'amount' => $amount,
                'due_date' => $dueDate,
                'status' => $status,
                'paid_amount' => $paidAmount,
                'paid_date' => $paidDate,
                'remarks' => $status === 'paid' ? 'Payment completed' : ($status === 'partial' ? 'Partial payment made' : 'Payment pending'),
                'collected_by' => $status !== 'unpaid' ? 2 : null, // teacher ID
            ]);

            $this->command->info("Created fee: {$feeType} - $${amount} - {$status}");
        }

        $this->command->info('Sample fees created successfully!');
    }
}
