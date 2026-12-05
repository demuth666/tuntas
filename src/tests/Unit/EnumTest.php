<?php

namespace Tests\Unit;

use App\Enums\LetterStatus;
use App\Enums\ReceiptStatus;
use App\Enums\ResponseStatus;
use App\Enums\UserRole;
use PHPUnit\Framework\TestCase;

class EnumTest extends TestCase
{
    public function test_all_enums_provide_non_empty_labels_and_colors(): void
    {
        foreach ([UserRole::cases(), LetterStatus::cases(), ReceiptStatus::cases(), ResponseStatus::cases()] as $cases) {
            foreach ($cases as $case) {
                $this->assertNotEmpty($case->label(), "Missing label for {$case->name}");
                $this->assertNotEmpty($case->color(), "Missing color for {$case->name}");
            }
        }
    }

    public function test_user_role_dashboard_routes(): void
    {
        $this->assertSame('admin.dashboard', UserRole::ADMIN->dashboardRoute());
        $this->assertSame('mahasiswa.dashboard', UserRole::MAHASISWA->dashboardRoute());
        $this->assertSame('instansi.dashboard', UserRole::INSTANSI->dashboardRoute());
    }
}
