<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserRoleManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_registration_creates_siswa_and_auto_logins_with_registered_name(): void
    {
        $response = $this->post(route('register.process'), [
            'name' => 'Rafi Siswa Baru',
            'email' => 'rafi@sekolah.test',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();

        $user = User::where('email', 'rafi@sekolah.test')->first();
        $this->assertNotNull($user);
        $this->assertSame('siswa', $user->role);
        $this->assertSame('Rafi Siswa Baru', auth()->user()->name);

        $dashboard = $this->get(route('dashboard'));
        $dashboard->assertOk();
        $dashboard->assertSee('Rafi Siswa Baru');
        $dashboard->assertSee('siswa');
    }

    public function test_non_admin_cannot_access_admin_user_management(): void
    {
        foreach (['siswa', 'guru', 'teknisi'] as $role) {
            $user = User::create([
                'name' => "User {$role}",
                'email' => "{$role}@example.test",
                'password' => 'password',
                'role' => $role,
            ]);

            $this->actingAs($user)
                ->get(route('admin.users.index'))
                ->assertForbidden();

            $this->actingAs($user)
                ->patch(route('admin.users.update-role', $user), ['role' => 'admin'])
                ->assertForbidden();
        }
    }

    public function test_admin_can_manage_user_roles_and_cannot_demote_self(): void
    {
        $admin = User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@example.test',
            'password' => 'password',
            'role' => 'admin',
        ]);

        $siswa = User::create([
            'name' => 'Calon Guru',
            'email' => 'calonguru@example.test',
            'password' => 'password',
            'role' => 'siswa',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Calon Guru');

        // Admin promotes siswa to guru
        $this->actingAs($admin)
            ->patch(route('admin.users.update-role', $siswa), ['role' => 'guru'])
            ->assertRedirect(route('admin.users.index'));

        $this->assertSame('guru', $siswa->fresh()->role);

        // Admin creates teknisi directly
        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'Teknisi Baru',
                'email' => 'teknisibaru@example.test',
                'password' => 'password123',
                'role' => 'teknisi',
            ])
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'teknisibaru@example.test',
            'role' => 'teknisi',
        ]);

        // Admin cannot demote themselves
        $this->actingAs($admin)
            ->patch(route('admin.users.update-role', $admin), ['role' => 'siswa'])
            ->assertRedirect(route('admin.users.index'));

        $this->assertSame('admin', $admin->fresh()->role);
    }
}
