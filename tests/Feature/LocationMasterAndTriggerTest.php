<?php

namespace Tests\Feature;

use App\Models\ComplaintLog;
use App\Models\Location;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LocationMasterAndTriggerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_crud_master_locations_and_non_admin_is_forbidden(): void
    {
        $admin = User::create([
            'name' => 'Admin Sekolah',
            'email' => 'admin@sekolah.test',
            'password' => 'password',
            'role' => 'admin',
        ]);

        $siswa = User::create([
            'name' => 'Siswa Biasa',
            'email' => 'siswa@sekolah.test',
            'password' => 'password',
            'role' => 'siswa',
        ]);

        $this->actingAs($siswa)->get(route('admin.locations.index'))->assertForbidden();

        $this->actingAs($admin)->get(route('admin.locations.index'))->assertOk();

        $this->actingAs($admin)
            ->post(route('admin.locations.store'), [
                'name' => 'Lab RPL 3',
                'building' => 'Gedung B',
                'floor' => 'Lantai 3',
                'code' => 'LAB-RPL-3',
            ])
            ->assertRedirect(route('admin.locations.index'));

        $location = Location::where('code', 'LAB-RPL-3')->first();
        $this->assertNotNull($location);

        $this->actingAs($admin)
            ->put(route('admin.locations.update', $location), [
                'name' => 'Lab RPL 3 Baru',
                'building' => 'Gedung B',
                'floor' => 'Lantai 3',
                'code' => 'LAB-RPL-3',
            ])
            ->assertRedirect(route('admin.locations.index'));

        $this->assertSame('Lab RPL 3 Baru', $location->fresh()->name);

        $this->actingAs($admin)
            ->delete(route('admin.locations.destroy', $location))
            ->assertRedirect(route('admin.locations.index'));

        $this->assertNull(Location::find($location->id));
    }

    public function test_complaint_insert_trigger_creates_initial_log_inside_transaction(): void
    {
        $siswa = User::create([
            'name' => 'Pelapor Trigger',
            'email' => 'pelapor@sekolah.test',
            'password' => 'password',
            'role' => 'siswa',
        ]);

        $this->actingAs($siswa)
            ->post(route('complaints.store'), [
                'title' => 'Lampu Kelas Mati',
                'facility' => 'Lampu',
                'location' => 'Kelas 11 RPL',
                'recipient_role' => 'teknisi',
                'description' => 'Lampu mati total.',
            ])
            ->assertRedirect(route('complaints.index'));

        $complaint = DB::selectOne('SELECT * FROM complaints WHERE user_id = ? LIMIT 1', [$siswa->id]);
        $this->assertNotNull($complaint);

        $logs = ComplaintLog::where('complaint_id', $complaint->id)->get();
        $this->assertCount(1, $logs);
        $this->assertNull($logs->first()->status_from);
        $this->assertSame('menunggu', $logs->first()->status_to);
        $this->assertSame($siswa->id, $logs->first()->user_id);
    }
}
