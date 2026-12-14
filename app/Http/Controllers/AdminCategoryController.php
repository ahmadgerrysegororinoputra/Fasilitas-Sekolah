<?php

namespace App\Http\Controllers;

use App\Models\FacilityCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminCategoryController extends Controller
{
    /**
     * Tampilkan daftar kategori fasilitas beserta fitur pencarian.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $query = FacilityCategory::query()->withCount('complaints')->orderBy('name');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $categories = $query->get();

        return view('admin.categories.index', compact('categories', 'search'));
    }

    /**
     * Simpan kategori fasilitas baru ke data master.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120', 'unique:facility_categories,name'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        FacilityCategory::create($data);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', "Kategori {$data['name']} berhasil ditambahkan.");
    }

    /**
     * Perbarui data kategori fasilitas yang sudah ada.
     */
    public function update(Request $request, FacilityCategory $category)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120', Rule::unique('facility_categories', 'name')->ignore($category->id)],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $category->update($data);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', "Kategori {$category->name} berhasil diperbarui.");
    }

    /**
     * Hapus kategori fasilitas dari master.
     */
    public function destroy(FacilityCategory $category)
    {
        $name = $category->name;
        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', "Kategori {$name} berhasil dihapus.");
    }
}
