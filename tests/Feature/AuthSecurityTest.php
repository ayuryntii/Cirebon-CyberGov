<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_does_not_expose_credentials_or_quick_role_links(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertDontSee('admin@diskominfo.go.id');
        $response->assertDontSee('auditor@diskominfo.go.id');
        $response->assertDontSee('it.opd@cirebonkab.go.id');
        $response->assertDontSee('pimpinan@cirebonkab.go.id');
        $response->assertDontSee('Default:');
        $response->assertDontSee('login/quick');
        $response->assertDontSee('switch-role');
    }

    public function test_legacy_quick_login_and_role_switch_routes_are_removed(): void
    {
        $this->get('/login/quick/admin')->assertStatus(404);
        $this->get('/switch-role/admin')->assertStatus(404);
    }

    public function test_guest_is_redirected_to_login_on_protected_routes(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/issues')->assertRedirect('/login');
        $this->get('/checklists')->assertRedirect('/login');
        $this->get('/web-scans')->assertRedirect('/login');
        $this->get('/teams')->assertRedirect('/login');
    }

    public function test_valid_user_can_authenticate_and_invalid_password_is_rejected(): void
    {
        $user = User::create([
            'name' => 'Test Auditor',
            'email' => 'tester@diskominfo.go.id',
            'password' => Hash::make('S3cureP@ssw0rd!'),
            'role' => 'auditor',
        ]);

        $this->post('/login', [
            'email' => 'tester@diskominfo.go.id',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->post('/login', [
            'email' => 'tester@diskominfo.go.id',
            'password' => 'S3cureP@ssw0rd!',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);
    }

    public function test_rbac_blocks_unauthorized_roles_from_restricted_endpoints(): void
    {
        $opdUser = User::create([
            'name' => 'OPD Operator',
            'email' => 'opd@cirebonkab.go.id',
            'password' => Hash::make('S3cureP@ssw0rd!'),
            'role' => 'opd',
        ]);

        $adminUser = User::create([
            'name' => 'Persandian Admin',
            'email' => 'secadmin@diskominfo.go.id',
            'password' => Hash::make('S3cureP@ssw0rd!'),
            'role' => 'admin',
        ]);

        $this->actingAs($opdUser)->get('/teams')->assertRedirect('/dashboard')->assertSessionHas('error');
        $this->actingAs($opdUser)->get('/risk-map')->assertRedirect('/dashboard')->assertSessionHas('error');
        $this->actingAs($adminUser)->get('/teams')->assertStatus(200);
    }

    public function test_each_role_receives_tailored_dashboard_view(): void
    {
        $roles = [
            'admin' => ['email' => 'a@diskominfo.go.id', 'see' => 'Pusat Kendali Tata Kelola Keamanan Informasi Daerah', 'dont' => 'Meja Kerja Inspeksi Lapangan'],
            'auditor' => ['email' => 'au@diskominfo.go.id', 'see' => 'Meja Kerja Inspeksi Lapangan', 'dont' => '/risk-map'],
            'opd' => ['email' => 'o@cirebonkab.go.id', 'see' => 'Capaian 11 Parameter Keamanan Instansi Anda', 'dont' => '/checklists/create'],
            'executive' => ['email' => 'e@cirebonkab.go.id', 'see' => 'Ringkasan Eksekutif Postur Keamanan Siber', 'dont' => '/checklists/create'],
        ];

        foreach ($roles as $role => $cfg) {
            $u = User::create([
                'name' => ucfirst($role) . ' Tester',
                'email' => $cfg['email'],
                'password' => Hash::make('S3cureP@ssw0rd!'),
                'role' => $role,
            ]);

            $res = $this->actingAs($u)->get('/dashboard');
            $res->assertStatus(200);
            $res->assertSee($cfg['see']);
            $res->assertDontSee($cfg['dont']);
        }
    }
}
