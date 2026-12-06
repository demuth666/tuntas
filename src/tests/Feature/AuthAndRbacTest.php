<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Livewire\Auth\Login;
use App\Models\Agency;
use App\Models\LetterType;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AuthAndRbacTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_renders_with_active_letter_types(): void
    {
        LetterType::create([
            'code' => 'OBS',
            'name' => 'Surat Izin Observasi',
            'description' => 'Observasi lapangan',
            'is_active' => true,
        ]);

        LetterType::create([
            'code' => 'NON',
            'name' => 'Surat Nonaktif',
            'description' => 'Tidak tampil',
            'is_active' => false,
        ]);

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('TUNTAS')
            ->assertSee('Surat Izin Observasi')
            ->assertDontSee('Surat Nonaktif');
    }

    public function test_admin_can_login_via_livewire_and_redirects_to_admin_dashboard(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@kampus.ac.id',
        ]);

        Livewire::test(Login::class)
            ->set('identifier', 'admin@kampus.ac.id')
            ->set('password', 'password')
            ->call('authenticate')
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_mahasiswa_can_login_with_nim_and_redirects_to_mahasiswa_dashboard(): void
    {
        $mahasiswa = User::factory()->mahasiswa()->create([
            'email' => 'mhs@kampus.ac.id',
            'nim' => '22011001',
        ]);

        Livewire::test(Login::class)
            ->set('identifier', '22011001')
            ->set('password', 'password')
            ->call('authenticate')
            ->assertRedirect(route('mahasiswa.dashboard'));

        $this->assertAuthenticatedAs($mahasiswa);
    }

    public function test_instansi_can_login_and_redirects_to_instansi_dashboard(): void
    {
        $agency = Agency::create([
            'name' => 'Dinas Sosial',
            'type' => 'Dinas',
        ]);

        $instansi = User::factory()->instansi($agency)->create([
            'email' => 'instansi@dinsos.go.id',
        ]);

        Livewire::test(Login::class)
            ->set('identifier', 'instansi@dinsos.go.id')
            ->set('password', 'password')
            ->call('authenticate')
            ->assertRedirect(route('instansi.dashboard'));

        $this->assertAuthenticatedAs($instansi);
    }

    public function test_invalid_credentials_fail_login(): void
    {
        User::factory()->mahasiswa()->create([
            'email' => 'mhs@kampus.ac.id',
            'nim' => '22011001',
        ]);

        Livewire::test(Login::class)
            ->set('identifier', '22011001')
            ->set('password', 'wrong-password')
            ->call('authenticate')
            ->assertHasErrors(['identifier']);

        $this->assertGuest();
    }

    public function test_role_middleware_enforces_strict_dashboard_isolation(): void
    {
        $agency = Agency::create(['name' => 'Dinas Test', 'type' => 'Dinas']);
        $admin = User::factory()->admin()->create();
        $mahasiswa = User::factory()->mahasiswa()->create();
        $instansi = User::factory()->instansi($agency)->create();

        // Guest redirected to login
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('mahasiswa.dashboard'))->assertRedirect(route('login'));
        $this->get(route('instansi.dashboard'))->assertRedirect(route('login'));

        // Mahasiswa only accesses mahasiswa dashboard
        $this->actingAs($mahasiswa)->get(route('mahasiswa.dashboard'))->assertOk();
        $this->actingAs($mahasiswa)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($mahasiswa)->get(route('instansi.dashboard'))->assertForbidden();

        // Instansi only accesses instansi dashboard
        $this->actingAs($instansi)->get(route('instansi.dashboard'))->assertOk();
        $this->actingAs($instansi)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($instansi)->get(route('mahasiswa.dashboard'))->assertForbidden();

        // Admin only accesses admin dashboard
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('mahasiswa.dashboard'))->assertForbidden();
        $this->actingAs($admin)->get(route('instansi.dashboard'))->assertForbidden();
    }

    public function test_authenticated_user_can_logout(): void
    {
        $mahasiswa = User::factory()->mahasiswa()->create();

        $this->actingAs($mahasiswa)
            ->post(route('logout'))
            ->assertRedirect(route('home'));

        $this->assertGuest();
    }

    public function test_database_seeder_is_idempotent_and_seeds_all_roles(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('users', [
            'email' => 'admin@kampus.ac.id',
            'role' => UserRole::ADMIN->value,
        ]);
        $this->assertDatabaseHas('users', [
            'email' => 'mahasiswa@kampus.ac.id',
            'nim' => '22011001',
            'role' => UserRole::MAHASISWA->value,
        ]);
        $this->assertDatabaseHas('users', [
            'email' => 'instansi@dinsos.go.id',
            'role' => UserRole::INSTANSI->value,
        ]);
        $this->assertSame(5, Agency::count());
        $this->assertSame(5, LetterType::count());
    }

    public function test_forwarded_ngrok_headers_generate_https_urls_and_avoid_localhost_vite_hot(): void
    {
        $response = $this->withHeaders([
            'X-Forwarded-Proto' => 'https',
            'X-Forwarded-Host' => 'tuntas-demo.ngrok-free.app',
        ])->get('/');

        $response->assertOk()
            ->assertSee('https://tuntas-demo.ngrok-free.app/login')
            ->assertDontSee('http://localhost:5174')
            ->assertDontSee('http://localhost:8080');
    }
}
