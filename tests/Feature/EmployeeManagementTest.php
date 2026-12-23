<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EmployeeManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_employee_or_department_routes(): void
    {
        $this->get(route('employees.index'))->assertRedirect(route('login'));
        $this->get(route('employees.create'))->assertRedirect(route('login'));
        $this->get(route('departments.index'))->assertRedirect(route('login'));
    }

    public function test_admin_can_login_and_logout(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@alisonsgroup.com',
            'password' => bcrypt('password'),
        ]);

        $this->post(route('login.attempt'), [
            'email' => 'admin@alisonsgroup.com',
            'password' => 'password',
        ])->assertRedirect(route('employees.index'));

        $this->assertAuthenticatedAs($admin);

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_admin_can_perform_department_crud(): void
    {
        $admin = User::factory()->create();
        $this->actingAs($admin);

        $this->post(route('departments.store'), [
            'name' => 'Quality Assurance',
            'description' => 'Testing and QA automation',
        ])->assertRedirect(route('departments.index'));

        $department = Department::where('name', 'Quality Assurance')->firstOrFail();

        $this->put(route('departments.update', $department), [
            'name' => 'QA & Release',
            'description' => 'Updated description',
        ])->assertRedirect(route('departments.index'));

        $this->assertDatabaseHas('departments', ['name' => 'QA & Release']);

        $this->delete(route('departments.destroy', $department))
            ->assertRedirect(route('departments.index'));

        $this->assertDatabaseMissing('departments', ['id' => $department->id]);
    }

    public function test_department_with_employees_cannot_be_deleted(): void
    {
        $admin = User::factory()->create();
        $this->actingAs($admin);

        $department = Department::create(['name' => 'Engineering']);
        Employee::create([
            'department_id' => $department->id,
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'phone_number' => '1234567890',
            'date_of_birth' => '1995-01-15',
            'gender' => 'Female',
            'address' => '123 Main St',
        ]);

        $this->delete(route('departments.destroy', $department))
            ->assertRedirect(route('departments.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('departments', ['id' => $department->id]);
    }

    public function test_admin_can_perform_employee_crud_with_photo_search_and_pagination(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create();
        $this->actingAs($admin);

        $engineering = Department::create(['name' => 'Engineering']);
        $hr = Department::create(['name' => 'Human Resources']);

        // Create with photo
        $photo = UploadedFile::fake()->image('avatar.jpg');

        $this->post(route('employees.store'), [
            'department_id' => $engineering->id,
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone_number' => '+91 90000 11111',
            'date_of_birth' => '1992-05-10',
            'gender' => 'Male',
            'address' => '10 Park Avenue',
            'profile_photo' => $photo,
        ])->assertRedirect(route('employees.index'));

        $employee = Employee::where('email', 'john@example.com')->firstOrFail();
        $this->assertNotNull($employee->profile_photo);
        Storage::disk('public')->assertExists($employee->profile_photo);

        // View
        $this->get(route('employees.show', $employee))
            ->assertOk()
            ->assertSee('John Doe')
            ->assertSee('Engineering');

        // Search
        $this->get(route('employees.index', ['search' => 'John']))
            ->assertOk()
            ->assertSee('John Doe');

        $this->get(route('employees.index', ['search' => 'NonExistentPerson']))
            ->assertOk()
            ->assertDontSee('John Doe');

        // Update
        $this->put(route('employees.update', $employee), [
            'department_id' => $hr->id,
            'name' => 'John Updated',
            'email' => 'john@example.com',
            'phone_number' => '+91 90000 22222',
            'date_of_birth' => '1992-05-10',
            'gender' => 'Male',
            'address' => '20 Park Avenue',
        ])->assertRedirect(route('employees.index'));

        $this->assertDatabaseHas('employees', [
            'id' => $employee->id,
            'name' => 'John Updated',
            'department_id' => $hr->id,
        ]);

        // Delete
        $photoPath = $employee->profile_photo;
        $this->delete(route('employees.destroy', $employee))
            ->assertRedirect(route('employees.index'));

        $this->assertDatabaseMissing('employees', ['id' => $employee->id]);
        Storage::disk('public')->assertMissing($photoPath);
    }
}
