<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AccountSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AccountSeederTest extends TestCase
{
    use RefreshDatabase;

    private function setAccounts(array $owner, array $kasir = []): void
    {
        config(['pilot.accounts' => [
            'owner' => $owner + ['name' => null, 'email' => null, 'password' => null],
            'kasir' => $kasir + ['name' => null, 'email' => null, 'password' => null],
        ]]);
    }

    public function test_creates_account_with_given_password(): void
    {
        $this->setAccounts(['name' => 'Budi', 'email' => 'owner@toko.test', 'password' => 'rahasia123']);

        $this->seed(AccountSeeder::class);

        $user = User::where('email', 'owner@toko.test')->first();
        $this->assertNotNull($user);
        $this->assertSame('Budi', $user->name);
        $this->assertTrue(Hash::check('rahasia123', $user->password));
        $this->assertNotNull($user->email_verified_at);
    }

    public function test_generates_password_when_empty(): void
    {
        $this->setAccounts(['email' => 'owner@toko.test']);

        $this->seed(AccountSeeder::class);

        $user = User::where('email', 'owner@toko.test')->first();
        $this->assertNotNull($user);
        $this->assertSame('Owner', $user->name);
        $this->assertNotEmpty($user->password);
    }

    public function test_skips_account_without_email(): void
    {
        $this->setAccounts(['email' => 'owner@toko.test', 'password' => 'rahasia123'], ['name' => 'Kasir']);

        $this->seed(AccountSeeder::class);

        $this->assertSame(1, User::count());
    }

    public function test_rerun_keeps_password_when_not_provided(): void
    {
        $this->setAccounts(['email' => 'owner@toko.test', 'password' => 'rahasia123']);
        $this->seed(AccountSeeder::class);

        $this->setAccounts(['name' => 'Nama Baru', 'email' => 'owner@toko.test']);
        $this->seed(AccountSeeder::class);

        $user = User::where('email', 'owner@toko.test')->first();
        $this->assertSame(1, User::count());
        $this->assertSame('Nama Baru', $user->name);
        $this->assertTrue(Hash::check('rahasia123', $user->password));
    }

    public function test_created_account_can_log_in(): void
    {
        $this->setAccounts(['email' => 'owner@toko.test', 'password' => 'rahasia123']);
        $this->seed(AccountSeeder::class);

        $this->post('/login', ['email' => 'owner@toko.test', 'password' => 'rahasia123']);

        $this->assertAuthenticated();
    }

    public function test_assigns_roles_by_account_type(): void
    {
        config(['pilot.accounts' => [
            'superadmin' => ['name' => 'Admin', 'email' => 'admin@toko.test', 'password' => 'rahasia123'],
            'owner' => ['name' => 'Owner', 'email' => 'owner@toko.test', 'password' => 'rahasia123'],
            'kasir' => ['name' => 'Kasir', 'email' => 'kasir@toko.test', 'password' => 'rahasia123'],
        ]]);

        $this->seed(AccountSeeder::class);

        $this->assertSame('superadmin', User::where('email', 'admin@toko.test')->value('role'));
        $this->assertSame('owner', User::where('email', 'owner@toko.test')->value('role'));
        $this->assertSame('kasir', User::where('email', 'kasir@toko.test')->value('role'));
    }
}
