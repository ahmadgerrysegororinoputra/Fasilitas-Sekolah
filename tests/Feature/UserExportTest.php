<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;

class UserExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_export_users_to_excel_and_non_admin_is_forbidden(): void
    {
        $admin = User::factory()->create(['name' => 'Admin Utama', 'email' => 'admin@sekolah.test', 'role' => 'admin']);
        $guru = User::factory()->create(['name' => 'Budi Guru', 'email' => 'budi@sekolah.test', 'role' => 'guru']);
        $siswa = User::factory()->create(['name' => 'Ani Siswa', 'email' => 'ani@sekolah.test', 'role' => 'siswa']);

        $this->actingAs($siswa)
            ->get(route('admin.users.export.excel'))
            ->assertForbidden();

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Unduh Excel');

        $response = $this->actingAs($admin)
            ->get(route('admin.users.export.excel', ['role' => 'guru']));

        $response->assertOk();
        $this->assertStringContainsString(
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            (string) $response->headers->get('Content-Type')
        );

        $content = $response->streamedContent();
        $this->assertNotEmpty($content);

        $tempFile = tempnam(sys_get_temp_dir(), 'users_xlsx_');
        file_put_contents($tempFile, $content);

        try {
            $spreadsheet = IOFactory::load($tempFile);
            $sheet = $spreadsheet->getActiveSheet();

            $this->assertSame('Budi Guru', $sheet->getCell('B5')->getValue());
            $this->assertSame('budi@sekolah.test', $sheet->getCell('C5')->getValue());
            $this->assertSame('GURU', $sheet->getCell('D5')->getValue());
            $this->assertNull($sheet->getCell('B6')->getValue());
        } finally {
            @unlink($tempFile);
        }
    }
}
