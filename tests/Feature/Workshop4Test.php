<?php

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

function validCourseData(array $overrides = []): array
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

test('registration creates a normal user with a hashed password', function () {
    $response = $this->post('/register', [
        'name' => 'Workshop User',
        'email' => 'workshop@example.com',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
        'role' => 'admin',
    ]);

    $response->assertRedirect(route('dashboard'));
    $this->assertAuthenticated();

    $user = User::where('email', 'workshop@example.com')->firstOrFail();

    expect($user->role)->toBe('user')
        ->and($user->password)->not->toBe('Password123!')
        ->and(Hash::check('Password123!', $user->password))->toBeTrue();
});

test('registration validation rejects invalid and duplicate input', function () {
    User::factory()->create(['email' => 'duplicate@example.com']);

    $this->post('/register', [
        'name' => '',
        'email' => 'not-an-email',
        'password' => 'short',
        'password_confirmation' => 'different',
    ])
        ->assertSessionHasErrors(['name', 'email', 'password']);

    $this->post('/register', [
        'name' => 'Duplicate',
        'email' => 'duplicate@example.com',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
    ])
        ->assertSessionHasErrors('email');
});

test('valid login authenticates and regenerates the session', function () {
    $user = User::factory()->create([
        'email' => 'login@example.com',
        'password' => 'Password123!',
    ]);

    $oldSessionId = session()->getId();

    $this->post('/login', [
        'email' => 'login@example.com',
        'password' => 'Password123!',
    ])
        ->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($user);
    expect(session()->getId())->not->toBe($oldSessionId);
});

test('invalid login returns a generic error', function () {
    $this->post('/login', [
        'email' => 'missing@example.com',
        'password' => 'wrong-password',
    ])
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('protected course and student routes require authentication', function () {
    $this->get('/courses')->assertRedirect(route('login'));
    $this->get('/courses/create')->assertRedirect(route('login'));
    $this->get('/students')->assertRedirect(route('login'));
    $this->get('/students/create')->assertRedirect(route('login'));
});

test('logout invalidates authentication and the session', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post('/logout')
        ->assertRedirect(route('login'));

    $this->assertGuest();
    $this->get('/courses')->assertRedirect(route('login'));
});

test('course creation sets the authenticated owner', function () {
    $user = User::factory()->create(['role' => 'user']);

    $this->actingAs($user)
        ->post('/courses', validCourseData(['user_id' => 999]))
        ->assertRedirect(route('courses.index'));

    $course = Course::where('name', 'Laravel Workshop')->firstOrFail();

    expect($course->user_id)->toBe($user->id);
});

test('normal users only see their own courses', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $ownedCourse = $owner->courses()->create(validCourseData(['name' => 'Owned']));
    $otherCourse = $other->courses()->create(validCourseData(['name' => 'Other']));

    $response = $this->actingAs($owner)->get('/courses');

    $response->assertOk()
        ->assertViewHas('courses', fn ($courses) => $courses->contains($ownedCourse)
            && ! $courses->contains($otherCourse));
});

test('owner isolation prevents another user managing a course', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $course = $owner->courses()->create(validCourseData());

    $this->actingAs($other)->get("/courses/{$course->id}")->assertForbidden();
    $this->actingAs($other)->get("/courses/{$course->id}/edit")->assertForbidden();
    $this->actingAs($other)->put("/courses/{$course->id}", validCourseData())->assertForbidden();
    $this->actingAs($other)->delete("/courses/{$course->id}")->assertForbidden();
});

test('administrator can manage every course', function () {
    $owner = User::factory()->create();
    $admin = User::factory()->create(['role' => 'admin']);
    $course = $owner->courses()->create(validCourseData());

    $this->actingAs($admin)->get("/courses/{$course->id}")->assertOk();
    $this->actingAs($admin)->get("/courses/{$course->id}/edit")->assertOk();
    $this->actingAs($admin)->put("/courses/{$course->id}", validCourseData(['name' => 'Admin Updated']))
        ->assertRedirect(route('courses.show', $course));
    $this->actingAs($admin)->delete("/courses/{$course->id}")
        ->assertRedirect(route('courses.index'));

    $this->assertDatabaseMissing('courses', ['id' => $course->id]);
});

test('students are shared by authenticated users', function () {
    $first = User::factory()->create();
    $second = User::factory()->create();
    $student = Student::create([
        'name' => 'Shared Student',
        'email' => 'shared@example.com',
        'phone' => '9800000000',
        'address' => 'Kathmandu',
        'date_of_birth' => '2004-01-01',
    ]);

    $this->actingAs($first)->get("/students/{$student->id}")->assertOk();
    $this->actingAs($second)->get("/students/{$student->id}/edit")->assertOk();
});
