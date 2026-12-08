<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class RawSqlComplaintTest extends TestCase
{
    use RefreshDatabase;

    public function test_raw_sql_complaint_crud_dashboard_notifications_and_exports(): void
    {
        $siswa = User::create([
            'name' => 'Budi Siswa',
            'email' => 'siswa@example.com',
            'password' => 'password',
            'role' => 'siswa',
        ]);

        $teknisi = User::create([
            'name' => 'Andi Teknisi',
            'email' => 'teknisi@example.com',
            'password' => 'password',
            'role' => 'teknisi',
        ]);

        $admin = User::create([
            'name' => 'Admin Sekolah',
            'email' => 'admin@example.com',
            'password' => 'password',
            'role' => 'admin',
        ]);

        // Siswa stores a complaint
        $this->actingAs($siswa)
            ->post(route('complaints.store'), [
                'title' => 'AC Ruang Kelas Rusak',
                'facility' => 'AC',
                'location' => 'Kelas X IPA 1',
                'recipient_role' => 'teknisi',
                'assigned_to' => $teknisi->id,
                'description' => 'AC tidak dingin sejak kemarin.',
            ])
            ->assertRedirect(route('complaints.index'));

        $row = DB::selectOne('SELECT * FROM complaints WHERE user_id = ? LIMIT 1', [$siswa->id]);
        $this->assertNotNull($row);
        $this->assertSame('AC Ruang Kelas Rusak', $row->title);
        $this->assertSame('menunggu', $row->status);

        // Notifications count via raw SQL
        $this->assertSame(1, $siswa->pendingNotificationsCount());
        $this->assertSame(1, $teknisi->pendingNotificationsCount());
        $this->assertSame(1, $admin->pendingNotificationsCount());

        // Dashboard & Index & Show & Edit
        $this->actingAs($siswa)->get(route('dashboard'))->assertOk()->assertSee('AC Ruang Kelas Rusak');
        $this->actingAs($siswa)->get(route('complaints.index', ['status' => 'menunggu', 'search' => 'AC']))->assertOk()->assertSee('AC Ruang Kelas Rusak');
        $this->actingAs($siswa)->get(route('complaints.create'))->assertOk();
        $this->actingAs($siswa)->get(route('complaints.show', $row->id))->assertOk()->assertSee('Andi Teknisi');
        $this->actingAs($siswa)->get(route('complaints.edit', $row->id))->assertOk();

        // Siswa updates complaint
        $this->actingAs($siswa)
            ->put(route('complaints.update', $row->id), [
                'title' => 'AC Ruang Kelas Mati Total',
                'facility' => 'AC',
                'location' => 'Kelas X IPA 1',
                'recipient_role' => 'teknisi',
                'assigned_to' => $teknisi->id,
                'description' => 'Sekarang mati total.',
            ])
            ->assertRedirect(route('complaints.show', $row->id));

        // Teknisi updates status & response
        $this->actingAs($teknisi)
            ->put(route('complaints.update', $row->id), [
                'status' => 'selesai',
                'response' => 'Sudah diperbaiki.',
                'assigned_to' => $teknisi->id,
            ])
            ->assertRedirect(route('complaints.show', $row->id));

        $updated = DB::selectOne('SELECT * FROM complaints WHERE id = ?', [$row->id]);
        $this->assertSame('selesai', $updated->status);
        $this->assertSame('Sudah diperbaiki.', $updated->response);
        $this->assertSame(0, $teknisi->pendingNotificationsCount());

        // Export routes
        $this->actingAs($admin)->get(route('complaints.export.print', ['search' => 'AC']))->assertOk()->assertSee('AC Ruang Kelas Mati Total');
        $this->actingAs($admin)->get(route('complaints.export.pdf'))->assertOk();
        $this->actingAs($admin)->get(route('complaints.export.excel'))->assertOk();

        // Siswa deletes complaint
        $this->actingAs($siswa)
            ->delete(route('complaints.destroy', $row->id))
            ->assertRedirect(route('complaints.index'));

        $deleted = DB::selectOne('SELECT * FROM complaints WHERE id = ?', [$row->id]);
        $this->assertNull($deleted);
    }
}
