<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Livewire\Admin\UserManager;
use App\Models\Agency;
use App\Models\LetterType;
use App\Models\User;
use App\Services\LetterWorkflowService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class AdminUserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_search_and_filter_users_by_role(): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'Admin Utama FISIP',
            'email' => 'admin.utama@fisip.test',
        ]);
        $student = User::factory()->mahasiswa()->create([
            'name' => 'Alya Kusuma',
            'email' => 'alya@student.test',
            'nim' => '22011055',
            'prodi' => 'Ilmu Komunikasi',
        ]);
        $agency = Agency::create(['name' => 'Dinas Sosial Kota', 'type' => 'Dinas']);
        $instansi = User::factory()->instansi($agency)->create([
            'name' => 'Operator Dinsos',
            'email' => 'operator@dinsos.test',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.users'))
            ->assertOk()
            ->assertSee('Manajemen Pengguna')
            ->assertSee($admin->name)
            ->assertSee($student->name)
            ->assertSee($instansi->name);

        Livewire::actingAs($admin)
            ->test(UserManager::class)
            ->set('roleFilter', UserRole::MAHASISWA->value)
            ->assertSee('Alya Kusuma')
            ->assertDontSee('Operator Dinsos')
            ->assertDontSee('Admin Utama FISIP')
            ->set('roleFilter', UserRole::INSTANSI->value)
            ->assertSee('Operator Dinsos')
            ->assertDontSee('Alya Kusuma')
            ->call('resetFilters')
            ->set('search', '22011055')
            ->assertSee('Alya Kusuma')
            ->assertDontSee('Operator Dinsos')
            ->set('search', 'Dinas Sosial')
            ->assertSee('Operator Dinsos')
            ->assertDontSee('Alya Kusuma');
    }

    public function test_admin_can_create_mahasiswa_instansi_and_admin_users(): void
    {
        $admin = User::factory()->admin()->create();
        $agency = Agency::create(['name' => 'Bappeda Kabupaten', 'type' => 'Lembaga']);

        Livewire::actingAs($admin)
            ->test(UserManager::class)
            ->call('openCreateModal')
            ->assertSet('showModal', true)
            ->set('role', UserRole::MAHASISWA->value)
            ->set('name', 'Budi Santoso')
            ->set('email', 'Budi.Santoso@Campus.ac.id')
            ->set('phone', '081234567890')
            ->set('nim', '23011009')
            ->set('prodi', 'Ilmu Pemerintahan')
            ->set('password', 'rahasia123')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('showModal', false);

        $mahasiswa = User::where('email', 'budi.santoso@campus.ac.id')->firstOrFail();
        $this->assertSame(UserRole::MAHASISWA, $mahasiswa->role);
        $this->assertSame('23011009', $mahasiswa->nim);
        $this->assertSame('Ilmu Pemerintahan', $mahasiswa->prodi);
        $this->assertNull($mahasiswa->agency_id);
        $this->assertNotNull($mahasiswa->email_verified_at);
        $this->assertTrue(Hash::check('rahasia123', $mahasiswa->password));

        Livewire::actingAs($admin)
            ->test(UserManager::class)
            ->call('openCreateModal')
            ->set('role', UserRole::INSTANSI->value)
            ->set('name', 'PIC Bappeda')
            ->set('email', 'pic@bappeda.go.id')
            ->set('agency_id', (string) $agency->id)
            ->set('password', 'instansi123')
            ->call('save')
            ->assertHasNoErrors();

        $instansiUser = User::where('email', 'pic@bappeda.go.id')->firstOrFail();
        $this->assertSame(UserRole::INSTANSI, $instansiUser->role);
        $this->assertSame($agency->id, $instansiUser->agency_id);
        $this->assertNull($instansiUser->nim);
        $this->assertNull($instansiUser->prodi);

        Livewire::actingAs($admin)
            ->test(UserManager::class)
            ->call('openCreateModal')
            ->set('role', UserRole::ADMIN->value)
            ->set('name', 'Admin Kedua')
            ->set('email', 'admin2@fisip.ac.id')
            ->set('password', 'adminpass99')
            ->call('save')
            ->assertHasNoErrors();

        $newAdmin = User::where('email', 'admin2@fisip.ac.id')->firstOrFail();
        $this->assertSame(UserRole::ADMIN, $newAdmin->role);
        $this->assertNull($newAdmin->nim);
        $this->assertNull($newAdmin->prodi);
        $this->assertNull($newAdmin->agency_id);
    }

    public function test_admin_can_edit_user_change_role_and_optionally_reset_password(): void
    {
        $admin = User::factory()->admin()->create();
        $agency = Agency::create(['name' => 'Dinas Pendidikan', 'type' => 'Dinas']);
        $student = User::factory()->mahasiswa()->create([
            'name' => 'Citra Lama',
            'email' => 'citra@campus.test',
            'nim' => '22019999',
            'prodi' => 'Sosiologi',
            'password' => 'passwordlama',
        ]);
        $originalHash = $student->password;

        // Edit without changing password
        Livewire::actingAs($admin)
            ->test(UserManager::class)
            ->call('openEditModal', $student->id)
            ->assertSet('editingUserId', $student->id)
            ->set('name', 'Citra Baru')
            ->set('prodi', 'Hubungan Internasional')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('showModal', false);

        $student->refresh();
        $this->assertSame('Citra Baru', $student->name);
        $this->assertSame('Hubungan Internasional', $student->prodi);
        $this->assertSame($originalHash, $student->password);

        // Switch role to Instansi and update password
        Livewire::actingAs($admin)
            ->test(UserManager::class)
            ->call('openEditModal', $student->id)
            ->set('role', UserRole::INSTANSI->value)
            ->set('agency_id', (string) $agency->id)
            ->set('password', 'passwordbaru123')
            ->call('save')
            ->assertHasNoErrors();

        $student->refresh();
        $this->assertSame(UserRole::INSTANSI, $student->role);
        $this->assertSame($agency->id, $student->agency_id);
        $this->assertNull($student->nim);
        $this->assertNull($student->prodi);
        $this->assertTrue(Hash::check('passwordbaru123', $student->password));
    }

    public function test_admin_cannot_demote_or_delete_own_account(): void
    {
        $admin = User::factory()->admin()->create();

        $this->assertFalse($admin->can('delete', $admin));

        Livewire::actingAs($admin)
            ->test(UserManager::class)
            ->call('openEditModal', $admin->id)
            ->set('role', UserRole::MAHASISWA->value)
            ->set('nim', '22010001')
            ->set('prodi', 'Sosiologi')
            ->call('save')
            ->assertHasErrors(['role']);

        $admin->refresh();
        $this->assertSame(UserRole::ADMIN, $admin->role);

        Livewire::actingAs($admin)
            ->test(UserManager::class)
            ->call('deleteUser', $admin->id);

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_admin_cannot_delete_user_with_requests_or_audit_logs_but_can_delete_unused_user(): void
    {
        $admin = User::factory()->admin()->create();
        $otherAdminWithLogs = User::factory()->admin()->create();
        $studentWithRequest = User::factory()->mahasiswa()->create();
        $unusedStudent = User::factory()->mahasiswa()->create();

        $letterType = LetterType::create(['code' => 'OBS', 'name' => 'Surat Izin Observasi', 'is_active' => true]);
        $agency = Agency::create(['name' => 'Kecamatan Sumbersari', 'type' => 'Kecamatan']);

        $workflow = app(LetterWorkflowService::class);
        $letter = $workflow->createRequest($studentWithRequest, [
            'letter_type_id' => $letterType->id,
            'agency_id' => $agency->id,
            'course_or_activity' => 'Observasi Pelayanan',
            'purpose' => 'Observasi pelayanan masyarakat kecamatan.',
            'planned_date' => now()->addDays(5)->toDateString(),
        ]);
        $workflow->approveForProcessing($letter, $otherAdminWithLogs);

        Livewire::actingAs($admin)
            ->test(UserManager::class)
            ->call('deleteUser', $studentWithRequest->id);

        $this->assertDatabaseHas('users', ['id' => $studentWithRequest->id]);

        Livewire::actingAs($admin)
            ->test(UserManager::class)
            ->call('deleteUser', $otherAdminWithLogs->id);

        $this->assertDatabaseHas('users', ['id' => $otherAdminWithLogs->id]);

        Livewire::actingAs($admin)
            ->test(UserManager::class)
            ->call('deleteUser', $unusedStudent->id);

        $this->assertDatabaseMissing('users', ['id' => $unusedStudent->id]);
    }

    public function test_validation_enforces_role_specific_fields_and_uniqueness(): void
    {
        $admin = User::factory()->admin()->create();
        $existingStudent = User::factory()->mahasiswa()->create([
            'email' => 'taken@campus.test',
            'nim' => '22018888',
        ]);

        Livewire::actingAs($admin)
            ->test(UserManager::class)
            ->call('openCreateModal')
            ->set('role', UserRole::MAHASISWA->value)
            ->set('name', 'Test User')
            ->set('email', $existingStudent->email)
            ->set('nim', $existingStudent->nim)
            ->set('prodi', '')
            ->set('password', 'short')
            ->call('save')
            ->assertHasErrors(['email', 'nim', 'prodi', 'password']);

        Livewire::actingAs($admin)
            ->test(UserManager::class)
            ->call('openCreateModal')
            ->set('role', UserRole::INSTANSI->value)
            ->set('name', 'Operator Tanpa Instansi')
            ->set('email', 'noagency@instansi.test')
            ->set('agency_id', '')
            ->set('password', 'password123')
            ->call('save')
            ->assertHasErrors(['agency_id']);
    }

    public function test_non_admin_users_cannot_access_user_manager(): void
    {
        $student = User::factory()->mahasiswa()->create();
        $agency = Agency::create(['name' => 'Dinas Kebudayaan', 'type' => 'Dinas']);
        $instansi = User::factory()->instansi($agency)->create();

        $this->get(route('admin.users'))->assertRedirect(route('login'));

        $this->actingAs($student)->get(route('admin.users'))->assertForbidden();
        $this->actingAs($instansi)->get(route('admin.users'))->assertForbidden();

        Livewire::actingAs($student)
            ->test(UserManager::class)
            ->assertForbidden();

        Livewire::actingAs($instansi)
            ->test(UserManager::class)
            ->assertForbidden();
    }
}
