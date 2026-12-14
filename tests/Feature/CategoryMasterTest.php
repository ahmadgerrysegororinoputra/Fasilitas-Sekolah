<?php

namespace Tests\Feature;

use App\Models\FacilityCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryMasterTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_crud_facility_categories_and_non_admin_is_forbidden(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $siswa = User::factory()->create(['role' => 'siswa']);

        $this->actingAs($siswa)->get(route('admin.categories.index'))->assertForbidden();
        $this->actingAs($admin)->get(route('admin.categories.index'))->assertOk();

        $this->actingAs($admin)
            ->post(route('admin.categories.store'), [
                'name' => 'Olahraga & Lapangan',
                'description' => 'Peralatan olahraga dan area lapangan',
            ])
            ->assertRedirect(route('admin.categories.index'));

        $category = FacilityCategory::where('name', 'Olahraga & Lapangan')->first();
        $this->assertNotNull($category);

        // Verify the new category appears in the complaint creation form for siswa
        $this->actingAs($siswa)
            ->get(route('complaints.create'))
            ->assertOk()
            ->assertSee('Olahraga &amp; Lapangan', false);

        $this->actingAs($admin)
            ->put(route('admin.categories.update', $category), [
                'name' => 'Fasilitas Olahraga',
                'description' => 'Diperbarui',
            ])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertSame('Fasilitas Olahraga', $category->fresh()->name);

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'));

        $this->assertNull(FacilityCategory::find($category->id));
    }
}
