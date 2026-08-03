<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\CourseProgram;
use App\Models\Enrollment;
use App\Models\Exam;
use App\Models\Question;
use App\Models\Schedule;
use App\Models\Subject;
use App\Models\Syllabus;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $admin = User::create([
            'name' => 'System Administrator',
            'email' => 'admin@deducore.com',
            'password' => 'password',
            'role' => 'super_admin',
            'school_id' => 'ADM-0001',
            'phone' => '0917-000-0000',
            'gender' => 'Male',
            'status' => 'active',
            'email_verified_at' => $now,
        ]);

        $clerk = User::create([
            'name' => 'Registrar Clerk',
            'email' => 'clerk@deducore.com',
            'password' => 'password',
            'role' => 'clerk',
            'school_id' => 'CLK-0001',
            'phone' => '0917-000-0001',
            'gender' => 'Female',
            'status' => 'active',
            'email_verified_at' => $now,
        ]);

        $instructor = User::create([
            'name' => 'Instructor John Reyes',
            'email' => 'instructor@deducore.com',
            'password' => 'password',
            'role' => 'instructor',
            'school_id' => 'INS-0001',
            'phone' => '0917-000-0002',
            'gender' => 'Male',
            'status' => 'active',
            'email_verified_at' => $now,
        ]);

        $instructor2 = User::create([
            'name' => 'Instructor Maria Santos',
            'email' => 'instructor2@deducore.com',
            'password' => 'password',
            'role' => 'instructor',
            'school_id' => 'INS-0002',
            'phone' => '0917-000-0003',
            'gender' => 'Female',
            'status' => 'active',
            'email_verified_at' => $now,
        ]);

        $bsit = CourseProgram::create([
            'code' => 'BSIT',
            'name' => 'Bachelor of Science in Information Technology',
            'description' => 'Focuses on the study of information technology including software development, networking, and database systems.',
            'duration_years' => 4,
        ]);

        $bsed = CourseProgram::create([
            'code' => 'BSED',
            'name' => 'Bachelor of Secondary Education',
            'description' => 'Prepares students to become secondary education teachers.',
            'duration_years' => 4,
        ]);

        $student1 = User::create([
            'name' => 'Student Juan Dela Cruz',
            'email' => 'student@deducore.com',
            'password' => 'password',
            'role' => 'student',
            'school_id' => 'STU-0001',
            'phone' => '0917-000-0101',
            'gender' => 'Male',
            'address' => '123 Main St, City',
            'course_program_id' => $bsit->id,
            'class_group' => 'BSIT-1A',
            'year_level' => 1,
            'block' => 'A',
            'status' => 'active',
            'email_verified_at' => $now,
        ]);

        $student2 = User::create([
            'name' => 'Student Ana Cruz',
            'email' => 'student2@deducore.com',
            'password' => 'password',
            'role' => 'student',
            'school_id' => 'STU-0002',
            'phone' => '0917-000-0102',
            'gender' => 'Female',
            'address' => '456 Quezon Ave, City',
            'course_program_id' => $bsit->id,
            'class_group' => 'BSIT-1A',
            'year_level' => 1,
            'block' => 'A',
            'status' => 'active',
            'email_verified_at' => $now,
        ]);

        $student3 = User::create([
            'name' => 'Student Pedro Santos',
            'email' => 'student3@deducore.com',
            'password' => 'password',
            'role' => 'student',
            'school_id' => 'STU-0003',
            'phone' => '0917-000-0103',
            'gender' => 'Male',
            'address' => '789 Rizal St, City',
            'course_program_id' => $bsit->id,
            'class_group' => 'BSIT-1B',
            'year_level' => 1,
            'block' => 'B',
            'status' => 'active',
            'email_verified_at' => $now,
        ]);

        $subject1 = Subject::create([
            'subject_code' => 'CS101',
            'subject_title' => 'Introduction to Computing',
            'description' => 'Foundational concepts of computing, hardware, software, and information technology.',
            'units' => 3,
            'course_program_id' => $bsit->id,
            'status' => 'active',
        ]);

        $subject2 = Subject::create([
            'subject_code' => 'WEB101',
            'subject_title' => 'Web Systems and Technologies',
            'description' => 'Client and server-side web development concepts and technologies.',
            'units' => 3,
            'course_program_id' => $bsit->id,
            'status' => 'active',
        ]);

        $subject3 = Subject::create([
            'subject_code' => 'DB101',
            'subject_title' => 'Database Management Systems',
            'description' => 'Relational database design, SQL, and database administration.',
            'units' => 3,
            'course_program_id' => $bsit->id,
            'status' => 'active',
        ]);

        $schedule1 = Schedule::create([
            'subject_id' => $subject1->id,
            'instructor_id' => $instructor->id,
            'day_of_week' => 'Monday',
            'start_time' => '08:00',
            'end_time' => '10:00',
            'room_number' => 'Lab 201',
            'class_group' => 'BSIT-1A',
            'academic_year' => '2025-2026',
            'semester' => '1st Semester',
            'status' => 'active',
        ]);

        $schedule2 = Schedule::create([
            'subject_id' => $subject2->id,
            'instructor_id' => $instructor->id,
            'day_of_week' => 'Wednesday',
            'start_time' => '13:00',
            'end_time' => '16:00',
            'room_number' => 'Lab 203',
            'class_group' => 'BSIT-1A',
            'academic_year' => '2025-2026',
            'semester' => '1st Semester',
            'status' => 'active',
        ]);

        $schedule3 = Schedule::create([
            'subject_id' => $subject3->id,
            'instructor_id' => $instructor2->id,
            'day_of_week' => 'Friday',
            'start_time' => '09:00',
            'end_time' => '12:00',
            'room_number' => 'Lab 205',
            'class_group' => 'BSIT-1A',
            'academic_year' => '2025-2026',
            'semester' => '1st Semester',
            'status' => 'active',
        ]);

        foreach ([$student1, $student2] as $student) {
            foreach ([$schedule1, $schedule2, $schedule3] as $schedule) {
                Enrollment::create([
                    'student_id' => $student->id,
                    'schedule_id' => $schedule->id,
                    'enrolled_by' => $clerk->id,
                    'status' => 'approved',
                    'enrolled_at' => $now,
                    'approved_at' => $now,
                ]);
            }
        }

        Enrollment::create([
            'student_id' => $student3->id,
            'schedule_id' => $schedule1->id,
            'enrolled_by' => $clerk->id,
            'status' => 'approved',
            'enrolled_at' => $now,
            'approved_at' => $now,
        ]);

        $exam1 = Exam::create([
            'subject_id' => $subject1->id,
            'instructor_id' => $instructor->id,
            'schedule_id' => $schedule1->id,
            'exam_title' => 'Prelim Exam - Introduction to Computing',
            'description' => 'Covers lessons from the first half of the semester.',
            'duration_minutes' => 60,
            'total_questions' => 10,
            'passing_score' => 50,
            'allow_retake' => false,
            'status' => 'active',
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addDays(14),
        ]);

        $exam2 = Exam::create([
            'subject_id' => $subject2->id,
            'instructor_id' => $instructor->id,
            'schedule_id' => $schedule2->id,
            'exam_title' => 'Quiz 1 - HTML & CSS Basics',
            'description' => 'Short quiz on HTML structure and CSS styling.',
            'duration_minutes' => 30,
            'total_questions' => 10,
            'passing_score' => 50,
            'allow_retake' => true,
            'status' => 'active',
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addDays(7),
        ]);

        $sampleQuestions = [
            [
                'text' => 'Which of the following is considered the "brain" of the computer?',
                'type' => 'mcq',
                'a' => 'RAM', 'b' => 'CPU', 'c' => 'Hard Drive', 'd' => 'Monitor',
                'answer' => 'B', 'marks' => 5, 'order' => 1,
            ],
            [
                'text' => 'The binary number system uses only which two digits?',
                'type' => 'mcq',
                'a' => '1 and 2', 'b' => '0 and 1', 'c' => 'A and B', 'd' => 'On and Off',
                'answer' => 'B', 'marks' => 5, 'order' => 2,
            ],
            [
                'text' => 'RAM stands for Random Access Memory.',
                'type' => 'true_false',
                'a' => 'True', 'b' => 'False',
                'answer' => 'A', 'marks' => 5, 'order' => 3,
            ],
            [
                'text' => 'An operating system is application software.',
                'type' => 'true_false',
                'a' => 'True', 'b' => 'False',
                'answer' => 'B', 'marks' => 5, 'order' => 4,
            ],
            [
                'text' => 'Which of the following are examples of input devices? (Select all that apply)',
                'type' => 'multiple_correct',
                'a' => 'Keyboard', 'b' => 'Mouse', 'c' => 'Monitor', 'd' => 'Printer',
                'answer' => 'AB', 'marks' => 5, 'order' => 5,
            ],
        ];

        foreach ($sampleQuestions as $q) {
            Question::create([
                'exam_id' => $exam1->id,
                'question_text' => $q['text'],
                'question_type' => $q['type'],
                'option_a' => $q['a'],
                'option_b' => $q['b'],
                'option_c' => $q['c'] ?? null,
                'option_d' => $q['d'] ?? null,
                'option_e' => null,
                'correct_answer' => $q['answer'],
                'marks' => $q['marks'],
                'order' => $q['order'],
            ]);
        }

        foreach ($sampleQuestions as $i => $q) {
            Question::create([
                'exam_id' => $exam2->id,
                'question_text' => ($i + 1).'. '.$q['text'],
                'question_type' => $q['type'],
                'option_a' => $q['a'],
                'option_b' => $q['b'],
                'option_c' => $q['c'] ?? null,
                'option_d' => $q['d'] ?? null,
                'option_e' => null,
                'correct_answer' => $q['answer'],
                'marks' => $q['marks'],
                'order' => $i + 1,
            ]);
        }

        Announcement::create([
            'title' => 'Welcome to D-EduCore!',
            'content' => 'All students are encouraged to check their class schedules and submit enrollment applications through the portal. For questions, please visit the registrar\'s office.',
            'class_group' => null,
            'posted_by' => $admin->id,
        ]);

        Announcement::create([
            'title' => 'Prelim Exam Schedule',
            'content' => 'The preliminary exams will begin next week. Please review your schedule and prepare accordingly. Bring your student IDs.',
            'class_group' => 'BSIT-1A',
            'posted_by' => $instructor->id,
        ]);

        Syllabus::create([
            'subject_id' => $subject1->id,
            'schedule_id' => $schedule1->id,
            'instructor_id' => $instructor->id,
            'title' => 'Introduction to Computing - Week 1',
            'content_type' => 'lesson',
            'lesson_data' => [
                ['title' => 'What is a Computer?', 'content' => "A computer is an electronic device that manipulates information, or data. It has the ability to store, retrieve, and process data.\n\nComputers are used to perform a wide range of tasks: from simple calculations to complex simulations and AI."],
                ['title' => 'Hardware vs Software', 'content' => "Hardware refers to the physical components of a computer, such as the CPU, memory, and storage.\n\nSoftware is a set of instructions that tells the hardware what to do, including operating systems and applications."],
                ['title' => 'Types of Computers', 'content' => "Personal computers, laptops, servers, mainframes, and supercomputers are examples of the different types of computers based on size, speed, and purpose."],
            ],
            'duration_minutes' => 45,
        ]);

        Syllabus::create([
            'subject_id' => $subject2->id,
            'schedule_id' => $schedule2->id,
            'instructor_id' => $instructor->id,
            'title' => 'HTML & CSS Fundamentals',
            'content_type' => 'lesson',
            'lesson_data' => [
                ['title' => 'HTML Structure', 'content' => "HTML (HyperText Markup Language) is the standard markup language for creating web pages.\n\nA typical HTML document consists of nested elements like <html>, <head>, and <body>."],
                ['title' => 'CSS Basics', 'content' => "CSS (Cascading Style Sheets) controls the presentation of HTML elements, including colors, fonts, and layout."],
            ],
            'duration_minutes' => 40,
        ]);

        $this->command->info('Database seeded successfully.');
    }
}
