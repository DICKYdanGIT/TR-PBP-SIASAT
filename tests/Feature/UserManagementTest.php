<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $number, string $roleName): User
    {
        $role = Role::firstOrCreate(['name' => $roleName]);

        return User::create(['user_number' => $number, 'password' => 'password', 'role_id' => $role->id]);
    }

    public function test_admin_can_change_another_users_password(): void
    {
        $admin = $this->makeUser('A-1', 'admin');
        $target = $this->makeUser('S-1', 'mahasiswa');

        $this->actingAs($admin, 'sanctum')
            ->putJson("/api/users/{$target->id}", ['password' => 'rahasia123'])
            ->assertOk();

        $this->assertTrue(password_verify('rahasia123', $target->fresh()->password));
    }

    public function test_admin_can_delete_a_user_but_not_themselves(): void
    {
        $admin = $this->makeUser('A-1', 'admin');
        $target = $this->makeUser('S-1', 'mahasiswa');

        $this->actingAs($admin, 'sanctum')->deleteJson("/api/users/{$target->id}")->assertOk();
        $this->assertDatabaseMissing('users', ['id' => $target->id]);

        $this->actingAs($admin, 'sanctum')->deleteJson("/api/users/{$admin->id}")->assertStatus(422);
    }

    public function test_student_cannot_manage_users(): void
    {
        $student = $this->makeUser('S-2', 'mahasiswa');
        $other = $this->makeUser('S-3', 'mahasiswa');

        $this->actingAs($student, 'sanctum')->deleteJson("/api/users/{$other->id}")->assertForbidden();
    }
}
