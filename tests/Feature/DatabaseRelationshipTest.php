<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\CourseRating;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\Student;
use App\Models\Tutor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseRelationshipTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test the entire database relationship architecture.
     */
    public function test_database_relationships_work_correctly(): void
    {
        // 1. Create a Tutor User and Tutor profile
        $tutorUser = User::create([
            'first_name' => 'Karim',
            'second_name' => 'Al-Sharif',
            'last_name' => 'Mahmoud',
            'email' => 'tutor@example.com',
            'phone_number' => '01098765432',
            'password' => bcrypt('password123'),
            'role' => 'tutor',
        ]);

        $tutor = Tutor::create([
            'user_id' => $tutorUser->id,
            'medical_specialization' => 'طب بشري — تشريح',
            'personal_brief' => 'دكتوراه في علم التشريح البشري من جامعة القاهرة.',
        ]);

        // Assert 1:1 relation from User to Tutor
        $this->assertNotNull($tutorUser->tutor);
        $this->assertEquals('طب بشري — تشريح', $tutorUser->tutor->medical_specialization);
        $this->assertEquals('Karim', $tutor->user->first_name);
        $this->assertEquals('Karim Al-Sharif Mahmoud', $tutorUser->name); // Name accessor test

        // 2. Create a Student User and Student profile
        $studentUser = User::create([
            'first_name' => 'Ahmed',
            'second_name' => 'Mohammed',
            'last_name' => 'Ali',
            'email' => 'student@example.com',
            'phone_number' => '01012345678',
            'password' => bcrypt('password123'),
            'role' => 'student',
        ]);

        $student = Student::create([
            'user_id' => $studentUser->id,
        ]);

        // Assert 1:1 relation from User to Student
        $this->assertNotNull($studentUser->student);
        $this->assertEquals($studentUser->id, $student->user->id);

        // 3. Create a Course under the Tutor
        $course = Course::create([
            'tutor_id' => $tutor->id,
            'name' => 'التشريح البشري المتقدم',
            'description' => 'كورس تشريح متقدم للطلاب والخريجين.',
            'price' => 299.00,
            'level' => 'متوسط',
            'prerequisites' => 'علم التشريح 101',
            'specialization' => 'طب بشري',
            'duration_hours' => 15,
            'status' => 'published',
        ]);

        // Assert Course -> Tutor relationship
        $this->assertCount(1, $tutor->courses);
        $this->assertEquals('التشريح البشري المتقدم', $tutor->courses->first()->name);
        $this->assertEquals($tutor->id, $course->tutor->id);

        // 4. Create Lessons for the Course
        $lesson1 = Lesson::create([
            'course_id' => $course->id,
            'title' => 'مقدمة في علم التشريح',
            'description' => 'مقدمة عامة وفيديو تعريفي.',
            'content_type' => 'video',
            'content_url' => 'lessons/video1.mp4',
            'sort_order' => 1,
        ]);

        $lesson2 = Lesson::create([
            'course_id' => $course->id,
            'title' => 'تشريح الأطراف العلوية',
            'description' => 'ملف PDF تفصيلي.',
            'content_type' => 'document',
            'content_url' => 'lessons/doc2.pdf',
            'sort_order' => 2,
        ]);

        // Assert Course -> Lessons relationship
        $this->assertCount(2, $course->lessons);
        $this->assertEquals('مقدمة في علم التشريح', $course->lessons->first()->title);

        // 5. Enroll the Student in the Course (takes relationship)
        $student->courses()->attach($course->id, ['progress' => 45]);

        // Assert Many-to-Many Enrollment and pivot attribute
        $this->assertCount(1, $student->courses);
        $this->assertEquals('التشريح البشري المتقدم', $student->courses->first()->name);
        $this->assertEquals(45, $student->courses->first()->pivot->progress);
        $this->assertCount(1, $course->enrolledStudents);
        $this->assertEquals('Ahmed', $course->enrolledStudents->first()->user->first_name);

        // 6. Student rates the Course (rates relationship)
        $rating = CourseRating::create([
            'student_id' => $student->id,
            'course_id' => $course->id,
            'rating' => 5,
            'review' => 'كورس ممتاز جداً والشرح رائع!',
        ]);

        // Assert Ratings relationship and average helper
        $this->assertCount(1, $course->ratings);
        $this->assertEquals(5, $course->ratings->first()->rating);
        $this->assertEquals(5.0, $course->averageRating());

        // 7. Student saves/wishlists the Course (saves relationship)
        $student->savedCourses()->attach($course->id);

        // Assert Saved Courses Many-to-Many relationship
        $this->assertCount(1, $student->savedCourses);
        $this->assertEquals('التشريح البشري المتقدم', $student->savedCourses->first()->name);
        $this->assertCount(1, $course->savedByStudents);
    }
}
