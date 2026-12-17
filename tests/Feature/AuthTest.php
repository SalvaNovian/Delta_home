<?php

namespace Tests\Feature;

use App\Models\Pengguna;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use DatabaseTransactions;

    public function test_login_page_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('SIM-SDMK');
        $response->assertSee('Delta Home Cleaning Madiun');
    }

    public function test_owner_can_login_and_is_redirected_to_owner_dashboard(): void
    {
        $owner = Pengguna::create([
            'nama_pengguna' => 'Test Owner',
            'username' => 'test_owner_auth',
            'password_hash' => Hash::make('secret123'),
            'role' => 'Owner',
            'status_aktif' => 'Aktif',
        ]);

        $response = $this->post('/login', [
            'username' => 'test_owner_auth',
            'password' => 'secret123',
        ]);

        $response->assertRedirect(route('owner.dashboard'));
        $this->assertAuthenticatedAs($owner);
    }

    public function test_admin_can_login_and_is_redirected_to_admin_dashboard(): void
    {
        $admin = Pengguna::create([
            'nama_pengguna' => 'Test Admin',
            'username' => 'test_admin_auth',
            'password_hash' => Hash::make('secret123'),
            'role' => 'Admin',
            'status_aktif' => 'Aktif',
        ]);

        $response = $this->post('/login', [
            'username' => 'test_admin_auth',
            'password' => 'secret123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_login_fails_with_wrong_username(): void
    {
        $response = $this->from('/login')->post('/login', [
            'username' => 'tidak_ada_user',
            'password' => 'secret123',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_login_fails_with_wrong_password(): void
    {
        Pengguna::create([
            'nama_pengguna' => 'Test Owner',
            'username' => 'test_owner_wrong_pw',
            'password_hash' => Hash::make('secret123'),
            'role' => 'Owner',
            'status_aktif' => 'Aktif',
        ]);

        $response = $this->from('/login')->post('/login', [
            'username' => 'test_owner_wrong_pw',
            'password' => 'salah_password',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_inactive_user_cannot_login(): void
    {
        Pengguna::create([
            'nama_pengguna' => 'Test Non Aktif',
            'username' => 'test_nonaktif',
            'password_hash' => Hash::make('secret123'),
            'role' => 'Admin',
            'status_aktif' => 'Non-Aktif',
        ]);

        $response = $this->from('/login')->post('/login', [
            'username' => 'test_nonaktif',
            'password' => 'secret123',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_owner_cannot_access_admin_dashboard(): void
    {
        $owner = Pengguna::create([
            'nama_pengguna' => 'Test Owner',
            'username' => 'test_owner_403',
            'password_hash' => Hash::make('secret123'),
            'role' => 'Owner',
            'status_aktif' => 'Aktif',
        ]);

        $response = $this->actingAs($owner)->get(route('admin.dashboard'));

        $response->assertStatus(403);
    }

    public function test_admin_cannot_access_owner_dashboard(): void
    {
        $admin = Pengguna::create([
            'nama_pengguna' => 'Test Admin',
            'username' => 'test_admin_403',
            'password_hash' => Hash::make('secret123'),
            'role' => 'Admin',
            'status_aktif' => 'Aktif',
        ]);

        $response = $this->actingAs($admin)->get(route('owner.dashboard'));

        $response->assertStatus(403);
    }

    public function test_user_can_logout(): void
    {
        $owner = Pengguna::create([
            'nama_pengguna' => 'Test Owner',
            'username' => 'test_owner_logout',
            'password_hash' => Hash::make('secret123'),
            'role' => 'Owner',
            'status_aktif' => 'Aktif',
        ]);

        $response = $this->actingAs($owner)->post(route('logout'));

        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_guest_cannot_access_protected_dashboards(): void
    {
        $this->get(route('owner.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }
}
