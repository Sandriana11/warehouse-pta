<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class WarehouseRouteSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_open_main_warehouse_pages(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        foreach ([
            'dashboard', 'assets.index', 'assets.create',
            'stock-ins.index', 'stock-ins.create',
            'stock-outs.index', 'stock-outs.create',
            'stock-opnames.index', 'stock-opnames.create',
            'borrowings.index', 'profile.edit', 'password.change',
        ] as $routeName) {
            $this->actingAs($admin)->get(route($routeName))->assertOk();
        }
    }

    public function test_user_receives_forbidden_instead_of_not_found_for_asset_create(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)->get(route('assets.create'))->assertForbidden();
    }

    public function test_static_named_routes_used_by_blade_are_registered(): void
    {
        $missing = [];

        foreach (File::allFiles(resource_path('views')) as $file) {
            preg_match_all("/(?<!->)route\(\s*['\"]([^'\"]+)['\"]/", $file->getContents(), $matches);
            foreach ($matches[1] as $routeName) {
                if (!Route::has($routeName)) {
                    $missing[] = $file->getRelativePathname().': '.$routeName;
                }
            }
        }

        $this->assertSame([], array_values(array_unique($missing)), 'Blade views reference missing named routes.');
    }

    public function test_main_layout_contains_accessible_sidebar_controls_for_every_role(): void
    {
        foreach (['super_admin', 'admin', 'user'] as $role) {
            $account = User::factory()->create(['role' => $role]);
            $this->actingAs($account)->get(route('dashboard'))->assertOk()
                ->assertSee('id="sidebarToggle"', false)
                ->assertSee('aria-controls="warehouseSidebar"', false)
                ->assertSee('id="sidebarBackdrop"', false)
                ->assertSee('warehouse_sidebar_collapsed', false);
        }
    }

    public function test_dashboard_sections_have_explicit_responsive_card_wrappers(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get(route('dashboard'))->assertOk()
            ->assertSee('dashboard-kpi-card', false)
            ->assertSee('dashboard-chart-grid', false)
            ->assertSee('dashboard-panel-header', false)
            ->assertSee('Recent Transfers')
            ->assertSee('Recent Stock Movements')
            ->assertSee('Items Requiring Attention')
            ->assertSee('--dashboard-card-bg', false)
            ->assertSee('.warehouse-theme', false);
    }
}
