<?php

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function workshop5CourseData(array $overrides = []): array
{
    return array_merge([
        'name' => 'Laravel Workshop',
        'description' => 'Build a Laravel application.',
        'duration' => 12,
        'fee' => 199.99,
        'difficulty' => 'Medium',
        'is_active' => true,
    ], $overrides);
}

function workshop5StudentData(array $overrides = []): array
{
    return array_merge([
        'name' => 'Student',
        'email' => 'student@example.com',
        'phone' => '9800000000',
        'address' => 'Kathmandu',
        'date_of_birth' => '2004-01-01',
    ], $overrides);
}

test('course search keeps normal user course isolation', function () {
    $owner = User::factory()->create(['role' => 'user']);
    $other = User::factory()->create(['role' => 'user']);

    $owner->courses()->create(workshop5CourseData(['name' => 'Laravel Basics']));
    $other->courses()->create(workshop5CourseData(['name' => 'Laravel Advanced']));

    $this->actingAs($owner)
        ->getJson('/courses/search?search=Laravel')
        ->assertOk()
        ->assertJsonCount(1)
        ->assertJsonFragment(['name' => 'Laravel Basics'])
        ->assertJsonMissing(['name' => 'Laravel Advanced']);
});

test('course search allows administrators to search every course', function () {
    $owner = User::factory()->create(['role' => 'user']);
    $admin = User::factory()->create(['role' => 'admin']);

    $owner->courses()->create(workshop5CourseData(['name' => 'Laravel Basics']));
    $owner->courses()->create(workshop5CourseData(['name' => 'PHP Basics']));

    $this->actingAs($admin)
        ->getJson('/courses/search?search=Laravel')
        ->assertOk()
        ->assertJsonCount(1)
        ->assertJsonFragment(['name' => 'Laravel Basics']);
});

test('student index returns a view without loading students', function () {
    $user = User::factory()->create();
    Student::create(workshop5StudentData());

    $this->actingAs($user)
        ->get('/students')
        ->assertOk()
        ->assertViewIs('student.list')
        ->assertViewMissing('students');
});

test('student data endpoint searches and paginates students', function () {
    $user = User::factory()->create();

    for ($index = 1; $index <= 12; $index++) {
        Student::create(workshop5StudentData([
            'name' => "Matching Student {$index}",
            'email' => "matching{$index}@example.com",
        ]));
    }

    Student::create(workshop5StudentData([
        'name' => 'Other Student',
        'email' => 'other@example.com',
    ]));

    $this->actingAs($user)
        ->getJson('/students/data?search=Matching&page=2')
        ->assertOk()
        ->assertJsonPath('current_page', 2)
        ->assertJsonPath('last_page', 2)
        ->assertJsonCount(2, 'students')
        ->assertJsonMissing(['name' => 'Other Student']);
});
