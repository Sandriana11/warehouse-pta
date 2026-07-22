<?php
namespace Tests\Feature;

use App\Models\Asset;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AssetQrAndAuditLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_asset_receives_public_token_and_public_scan_uses_it(): void
    {
        $category = Category::create(['name'=>'IT Equipment','code'=>'IT','is_active'=>true]);
        $asset = Asset::create(['asset_code'=>'QR-001','asset_name'=>'Test Laptop','category_id'=>$category->id,
            'status'=>'active','condition'=>'good']);

        $this->assertNotNull($asset->public_token);
        $this->assertNotSame((string) $asset->id, $asset->public_token);
        $this->get(route('assets.public-scan',$asset->public_token))->assertOk()
            ->assertSee('Test Laptop')->assertDontSee('Purchase Price')->assertDontSee('PO Document');

        $admin = User::factory()->create(['role'=>'admin']);
        foreach (['small','medium','large'] as $size) {
            $this->actingAs($admin)->get(route('assets.label',[$asset,'size'=>$size]))
                ->assertOk()->assertSee('ASSET LABEL');
        }
    }

    public function test_invalid_public_scan_token_returns_not_found(): void
    {
        $this->get(route('assets.public-scan','00000000-0000-4000-8000-000000000000'))->assertNotFound();
    }

    public function test_admin_can_open_audit_logs_and_user_is_forbidden(): void
    {
        $admin = User::factory()->create(['role'=>'admin']);
        $user = User::factory()->create(['role'=>'user']);
        $this->actingAs($admin)->get(route('audit-logs.index'))->assertOk();
        $activity = \Spatie\Activitylog\Models\Activity::first();
        if ($activity) {
            $this->actingAs($admin)->get(route('audit-logs.show',$activity))->assertOk();
        }
        $this->actingAs($user)->get(route('audit-logs.index'))->assertForbidden();
    }
}
