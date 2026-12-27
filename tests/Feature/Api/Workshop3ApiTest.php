<?php

use App\Models\Course;
use App\Models\Student;

test('student API supports CRUD with resource responses', function () {
    $createResponse = $this->postJson('/api/students', [
        'name' => 'Ada Lovelace',
        'email' => 'ada@example.com',
        'phone' => '123456789',
        'address' => 'London',
        'date_of_birth' => '2000-01-01',
    ]);

    $createResponse
        ->assertCreated()
        ->assertJsonPath('data.name', 'Ada Lovelace')
        ->assertJsonPath('data.email', 'ada@example.com')
        ->assertJsonPath('data.date_of_birth', '2000-01-01');

    $student = Student::where('email', 'ada@example.com')->firstOrFail();

    $this->getJson('/api/students')
        ->assertOk()
        ->assertJsonPath('data.0.id', $student->id);

    $this->getJson("/api/students/{$student->id}")
        ->assertOk()
        ->assertJsonPath('data.id', $student->id);

    $this->putJson("/api/students/{$student->id}", [
        'name' => 'Ada Byron',
        'email' => 'ada@example.com',
        'phone' => '987654321',
        'address' => 'London',
        'date_of_birth' => '2000-01-01',
    ])
        ->assertOk()
        ->assertJsonPath('data.name', 'Ada Byron');

    $this->deleteJson("/api/students/{$student->id}")
        ->assertNoContent();

    $this->assertDatabaseMissing('students', ['id' => $student->id]);
});

test('student API validates requests', function () {
    $this->postJson('/api/students', [
        'name' => '',
        'email' => 'not-an-email',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['name', 'email', 'phone']);
});

test('course API supports CRUD with resource responses', function () {
    $createResponse = $this->postJson('/api/courses', [
        'name' => 'Laravel Fundamentals',
        'description' => 'Build applications with Laravel.',
        'duration' => 12,
        'fee' => 199.99,
        'difficulty' => 'Medium',
        'is_active' => true,
    ]);

    $createResponse
        ->assertCreated()
        ->assertJsonPath('data.name', 'Laravel Fundamentals')
        ->assertJsonPath('data.fee', '199.99')
        ->assertJsonPath('data.is_active', true);

    $course = Course::where('name', 'Laravel Fundamentals')->firstOrFail();

    $this->getJson('/api/courses')
        ->assertOk()
        ->assertJsonPath('data.0.id', $course->id);

    $this->getJson("/api/courses/{$course->id}")
        ->assertOk()
        ->assertJsonPath('data.id', $course->id);

    $this->putJson("/api/courses/{$course->id}", [
        'name' => 'Advanced Laravel',
        'description' => 'Build production applications.',
        'duration' => 16,
        'fee' => 249.99,
        'difficulty' => 'Hard',
        'is_active' => false,
    ])
        ->assertOk()
        ->assertJsonPath('data.name', 'Advanced Laravel')
        ->assertJsonPath('data.is_active', false);

    $this->deleteJson("/api/courses/{$course->id}")
        ->assertNoContent();

    $this->assertDatabaseMissing('courses', ['id' => $course->id]);
});

test('course API validates requests', function () {
    $this->postJson('/api/courses', [
        'name' => '',
        'duration' => 0,
        'fee' => -1,
        'difficulty' => 'Impossible',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['name', 'duration', 'fee', 'difficulty']);
});
