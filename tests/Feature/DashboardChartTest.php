<?php

namespace Tests\Feature;

use App\Models\Complaint;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardChartTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_displays_chart_js_and_completion_percentage(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $siswa = User::factory()->create(['role' => 'siswa']);

        $baseAttributes = [
            'user_id' => $siswa->id,
            'facility' => 'Proyektor',
            'location' => 'Ruang Kelas 10A',
            'recipient_role' => 'teknisi',
            'urgency' => 'sedang',
            'description' => 'Deskripsi pengaduan uji.',
        ];

        Complaint::create(array_merge($baseAttributes, ['title' => 'Laporan 1', 'status' => 'selesai']));
        Complaint::create(array_merge($baseAttributes, ['title' => 'Laporan 2', 'status' => 'selesai']));
        Complaint::create(array_merge($baseAttributes, ['title' => 'Laporan 3', 'status' => 'diproses']));
        Complaint::create(array_merge($baseAttributes, ['title' => 'Laporan 4', 'status' => 'menunggu']));

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Persentase Laporan Selesai');
        $response->assertSee('2 dari 4 laporan telah beres dikerjakan');
        $response->assertSee('50%');
        $response->assertSee('complaintStatusChart');
        $response->assertSee('complaintMonthlyChart');
        $response->assertSee('chart.js');
    }

    public function test_non_admin_dashboard_does_not_render_admin_charts(): void
    {
        $siswa = User::factory()->create(['role' => 'siswa']);

        $response = $this->actingAs($siswa)->get(route('dashboard'));

        $response->assertOk();
        $response->assertDontSee('complaintStatusChart');
        $response->assertDontSee('complaintMonthlyChart');
    }
}
