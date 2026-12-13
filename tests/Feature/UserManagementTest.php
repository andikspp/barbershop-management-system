<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    private function superadmin(): User
    {
        return User::factory()->superadmin()->create();
    }

    public function test_superadmin_can_create_user(): void
    {
        $this->actingAs($this->superadmin())
            ->post('/users', [
                'name' => 'Kasir Baru',
                'email' => 'kasir@toko.test',
                'role' => 'kasir',
                'password' => 'rahasia123',
                'password_confirmation' => 'rahasia123',
            ])
            ->assertRedirect(route('users.index'));

        $user = User::where('email', 'kasir@toko.test')->first();
        $this->assertNotNull($user);
        $this->assertSame('kasir', $user->role);
        $this->assertTrue(Hash::check('rahasia123', $user->password));
    }

    public function test_create_rejects_invalid_role(): void
    {
        $this->actingAs($this->superadmin())
            ->post('/users', [
                'name' => 'X', 'email' => 'x@toko.test', 'role' => 'raja',
                'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
            ])
            ->assertSessionHasErrors('role');

        $this->assertDatabaseMissing('users', ['email' => 'x@toko.test']);
    }

    public function test_superadmin_can_change_role_and_keep_password_when_blank(): void
    {
        $target = User::factory()->kasir()->create(['password' => 'lama12345']);

        $this->actingAs($this->superadmin())
            ->put("/users/{$target->id}", [
                'name' => 'Naik Jabatan', 'email' => $target->email, 'role' => 'owner',
                'password' => '', 'password_confirmation' => '',
            ])
            ->assertRedirect(route('users.index'));

        $target->refresh();
        $this->assertSame('owner', $target->role);
        $this->assertSame('Naik Jabatan', $target->name);
        $this->assertTrue(Hash::check('lama12345', $target->password));
    }

    public function test_superadmin_can_reset_password(): void
    {
        $target = User::factory()->kasir()->create();

        $this->actingAs($this->superadmin())
            ->put("/users/{$target->id}", [
                'name' => $target->name, 'email' => $target->email, 'role' => 'kasir',
                'password' => 'baru12345', 'password_confirmation' => 'baru12345',
            ]);

        $this->assertTrue(Hash::check('baru12345', $target->fresh()->password));
    }

    public function test_superadmin_cannot_change_own_role(): void
    {
        $admin = $this->superadmin();

        $this->actingAs($admin)
            ->put("/users/{$admin->id}", [
                'name' => $admin->name, 'email' => $admin->email, 'role' => 'kasir',
            ])
            ->assertSessionHas('error');

        $this->assertSame('superadmin', $admin->fresh()->role);
    }

    public function test_superadmin_can_delete_other_user_but_not_self(): void
    {
        $admin = $this->superadmin();
        $target = User::factory()->kasir()->create();

        $this->actingAs($admin)->delete("/users/{$target->id}")->assertRedirect(route('users.index'));
        $this->assertNull($target->fresh());

        $this->actingAs($admin)->delete("/users/{$admin->id}")->assertSessionHas('error');
        $this->assertNotNull($admin->fresh());
    }

    public function test_can_delete_superadmin_when_another_exists(): void
    {
        $admin = $this->superadmin();
        $other = $this->superadmin();

        $this->actingAs($admin)->delete("/users/{$other->id}");

        $this->assertNull($other->fresh());
    }

    public function test_owner_cannot_create_update_or_delete_users(): void
    {
        $owner = User::factory()->owner()->create();
        $target = User::factory()->kasir()->create();

        $this->actingAs($owner)->post('/users', [
            'name' => 'X', 'email' => 'x@toko.test', 'role' => 'superadmin',
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
        ])->assertForbidden();

        $this->actingAs($owner)->put("/users/{$target->id}", [
            'name' => 'X', 'email' => $target->email, 'role' => 'owner',
        ])->assertForbidden();

        $this->actingAs($owner)->delete("/users/{$target->id}")->assertForbidden();

        $this->assertDatabaseMissing('users', ['email' => 'x@toko.test']);
        $this->assertSame('kasir', $target->fresh()->role);
    }

    public function test_profile_update_cannot_escalate_role(): void
    {
        $kasir = User::factory()->kasir()->create();

        $this->actingAs($kasir)->patch('/profile', [
            'name' => 'Kasir', 'email' => $kasir->email, 'role' => 'superadmin',
        ]);

        $this->assertSame('kasir', $kasir->fresh()->role);
    }

    public function test_create_and_edit_pages_render(): void
    {
        $admin = $this->superadmin();
        $kasir = User::factory()->kasir()->create();

        $this->actingAs($admin)->get('/users/create')->assertOk()->assertSee('Tambah User');
        $this->actingAs($admin)->get("/users/{$kasir->id}/edit")->assertOk()->assertSee($kasir->email);
        $this->actingAs($admin)->get("/users/{$admin->id}/edit")->assertOk()
            ->assertSee('role akun sendiri tidak dapat diubah');
    }
}
