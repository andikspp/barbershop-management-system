<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    /** Halaman yang hanya boleh dibuka owner. */
    public static function ownerOnlyPages(): array
    {
        return [
            'laporan' => ['/laporan'],
            'laporan data' => ['/laporan/data'],
            'laporan export' => ['/laporan/export'],
            'kapster' => ['/kapster'],
            'kapster tambah' => ['/kapster/create'],
            'jadwal kapster' => ['/kapster/jadwal'],
            'layanan' => ['/services'],
            'layanan tambah' => ['/services/create'],
        ];
    }

    /** Halaman operasional yang boleh dibuka kasir. */
    public static function cashierPages(): array
    {
        return [
            'dashboard' => ['/dashboard'],
            'booking' => ['/booking'],
            'booking tambah' => ['/booking/create'],
            'antrian' => ['/antrian'],
            'customer' => ['/customer'],
            'customer tambah' => ['/customer/create'],
            'profil' => ['/profile'],
        ];
    }

    /** @dataProvider ownerOnlyPages */
    public function test_kasir_is_forbidden_from_owner_pages(string $url): void
    {
        $this->actingAs(User::factory()->kasir()->create())
            ->get($url)
            ->assertForbidden();
    }

    /** @dataProvider ownerOnlyPages */
    public function test_owner_is_not_forbidden_from_owner_pages(string $url): void
    {
        $status = $this->actingAs(User::factory()->owner()->create())
            ->get($url)
            ->getStatusCode();

        $this->assertNotSame(403, $status);
    }

    /** @dataProvider cashierPages */
    public function test_kasir_can_open_operational_pages(string $url): void
    {
        $this->actingAs(User::factory()->kasir()->create())
            ->get($url)
            ->assertOk();
    }

    public function test_kasir_cannot_delete_booking_or_customer(): void
    {
        $kasir = User::factory()->kasir()->create();
        $now = now();

        $customerId = DB::table('customers')->insertGetId([
            'barbershop_id' => 1, 'name' => 'Pelanggan', 'phone' => '0811',
            'created_at' => $now, 'updated_at' => $now,
        ]);
        $bookingId = DB::table('bookings')->insertGetId([
            'barbershop_id' => 1, 'booking_code' => 'BK-TEST-1', 'customer_id' => $customerId,
            'booking_date' => $now->toDateString(), 'booking_time' => '10:00:00',
            'created_at' => $now, 'updated_at' => $now,
        ]);

        $this->actingAs($kasir)->delete("/booking/{$bookingId}")->assertForbidden();
        $this->actingAs($kasir)->delete("/customer/{$customerId}")->assertForbidden();

        $this->assertDatabaseHas('bookings', ['id' => $bookingId, 'deleted_at' => null]);
        $this->assertDatabaseHas('customers', ['id' => $customerId, 'deleted_at' => null]);
    }

    public function test_navigation_hides_owner_menus_for_kasir(): void
    {
        $this->actingAs(User::factory()->kasir()->create())
            ->get('/booking')
            ->assertOk()
            ->assertDontSee(route('laporan.index'))
            ->assertDontSee(route('kapster.index'))
            ->assertDontSee(route('services.index'));
    }

    public function test_navigation_shows_owner_menus_for_owner(): void
    {
        $this->actingAs(User::factory()->owner()->create())
            ->get('/booking')
            ->assertOk()
            ->assertSee(route('laporan.index'))
            ->assertSee(route('kapster.index'))
            ->assertSee(route('services.index'));
    }

    /** @dataProvider ownerOnlyPages */
    public function test_superadmin_can_access_owner_pages(string $url): void
    {
        $status = $this->actingAs(User::factory()->superadmin()->create())
            ->get($url)
            ->getStatusCode();

        $this->assertNotSame(403, $status);
    }

    public function test_only_superadmin_can_manage_users(): void
    {
        $this->actingAs(User::factory()->kasir()->create())->get('/users')->assertForbidden();
        $this->actingAs(User::factory()->owner()->create())->get('/users')->assertForbidden();
        $this->actingAs(User::factory()->owner()->create())->get('/users/create')->assertForbidden();
        $this->actingAs(User::factory()->superadmin()->create())->get('/users')->assertOk();
    }

    public function test_user_menu_visible_only_to_superadmin(): void
    {
        $this->actingAs(User::factory()->owner()->create())
            ->get('/booking')->assertDontSee(route('users.index'));

        $this->actingAs(User::factory()->superadmin()->create())
            ->get('/booking')->assertSee(route('users.index'));
    }

    public function test_dashboard_hides_monthly_revenue_from_kasir(): void
    {
        $this->actingAs(User::factory()->kasir()->create())
            ->get('/dashboard')
            ->assertOk()
            ->assertDontSee('Total Pendapatan')
            ->assertDontSee('Rata-rata per Hari')
            ->assertViewHas('monthlySummary', fn (array $s) => $s['revenue'] === null && $s['avg_daily_revenue'] === null);
    }

    public function test_dashboard_shows_monthly_revenue_to_owner_and_superadmin(): void
    {
        foreach ([User::factory()->owner()->create(), User::factory()->superadmin()->create()] as $user) {
            $this->actingAs($user)
                ->get('/dashboard')
                ->assertOk()
                ->assertSee('Total Pendapatan')
                ->assertSee('Rata-rata per Hari');
        }
    }
}
