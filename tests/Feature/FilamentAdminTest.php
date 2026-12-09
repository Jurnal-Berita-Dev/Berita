<?php

namespace Tests\Feature;

use App\Models\Ad;
use App\Models\User;
use Database\Seeders\NewsPortalSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class FilamentAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(NewsPortalSeeder::class);
    }

    public function test_guest_is_redirected_to_admin_login_and_login_page_loads(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertOk();
    }

    public function test_inactive_user_cannot_access_admin_panel(): void
    {
        $inactive = User::query()->create([
            'name' => 'Nonaktif',
            'email' => 'nonaktif@wartanusantara.id',
            'password' => Hash::make('password'),
            'role' => User::ROLE_ADMIN,
            'is_active' => false,
        ]);

        $this->actingAs($inactive)
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_super_admin_can_access_all_resources_and_site_settings(): void
    {
        $superAdmin = User::query()->where('role', User::ROLE_SUPER_ADMIN)->firstOrFail();

        $this->actingAs($superAdmin)->get('/admin')->assertOk();
        $this->actingAs($superAdmin)->get('/admin/posts')->assertOk();
        $this->actingAs($superAdmin)->get('/admin/categories')->assertOk();
        $this->actingAs($superAdmin)->get('/admin/tags')->assertOk();
        $this->actingAs($superAdmin)->get('/admin/pages')->assertOk();
        $this->actingAs($superAdmin)->get('/admin/ads')->assertOk();
        $this->actingAs($superAdmin)->get('/admin/users')->assertOk();
        $this->actingAs($superAdmin)->get('/admin/manage-site-settings')->assertOk();
    }

    public function test_admin_can_manage_editorial_content_but_cannot_access_system_menus_or_script_ads(): void
    {
        $admin = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();

        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($admin)->get('/admin/posts')->assertOk();
        $this->actingAs($admin)->get('/admin/categories')->assertOk();
        $this->actingAs($admin)->get('/admin/tags')->assertOk();
        $this->actingAs($admin)->get('/admin/pages')->assertOk();
        $this->actingAs($admin)->get('/admin/ads')->assertOk();

        // System menus restricted to Super Admin only
        $this->actingAs($admin)->get('/admin/users')->assertForbidden();
        $this->actingAs($admin)->get('/admin/manage-site-settings')->assertForbidden();

        // Script ad editing restricted to Super Admin only
        $scriptAd = Ad::query()->create([
            'name' => 'AdSense Header',
            'position' => Ad::POSITION_HEADER,
            'type' => Ad::TYPE_SCRIPT,
            'script_code' => '<script>console.log("ad")</script>',
            'is_active' => true,
        ]);

        $this->actingAs($admin)->get("/admin/ads/{$scriptAd->id}/edit")->assertForbidden();
    }
}
