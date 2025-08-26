<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Result;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Exam;

class SampleResultsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get test student
        $student = Student::where('email', 'test@example.com')->first();
        
        if (!$student) {
            $this->command->info('Test student not found. Skipping results seeding.');
            return;
        }

        // Get subjects and exams
        $subjects = Subject::take(3)->get();
        $exams = Exam::take(2)->get();

        if ($subjects->count() == 0 || $exams->count() == 0) {
            $this->command->info('No subjects or exams found. Skipping results seeding.');
            return;
        }

        // Create sample results
        foreach ($subjects as $subject) {
            foreach ($exams as $exam) {
                // Check if result already exists
                $existingResult = Result::where([
                    'student_id' => $student->id,
                    'subject_id' => $subject->id,
                    'exam_id' => $exam->id,
                ])->first();

                if (!$existingResult) {
                    $marks = rand(70, 95);
                    $maxMarks = 100;

                    Result::create([
                        'student_id' => $student->id,
                        'subject_id' => $subject->id,
                        'exam_id' => $exam->id,
                        'class_id' => $student->class_id,
                        'section_id' => $student->section_id,
                        'marks_obtained' => $marks,
                        'total_marks' => $maxMarks,
                        'entered_by' => 2, // teacher ID
                    ]);

                    $this->command->info("Created result: {$subject->name} - {$exam->name} - {$marks}/{$maxMarks}");
                }
            }
        }

        $this->command->info('Sample results created successfully!');
    }
}
