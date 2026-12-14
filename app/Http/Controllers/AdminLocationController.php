<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminLocationController extends Controller
{
    /**
     * Tampilkan daftar master lokasi beserta fitur pencarian dan pengurutan.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $query = Location::query()->orderBy('name');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('building', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        $locations = $query->get();

        return view('admin.locations.index', compact('locations', 'search'));
    }

    /**
     * Simpan lokasi baru ke data master.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'building' => ['nullable', 'string', 'max:100'],
            'floor' => ['nullable', 'string', 'max:50'],
            'code' => ['nullable', 'string', 'max:30', 'unique:locations,code'],
        ]);

        Location::create($data);

        return redirect()
            ->route('admin.locations.index')
            ->with('success', "Lokasi {$data['name']} berhasil ditambahkan.");
    }

    /**
     * Perbarui data lokasi yang sudah ada.
     */
    public function update(Request $request, Location $location)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'building' => ['nullable', 'string', 'max:100'],
            'floor' => ['nullable', 'string', 'max:50'],
            'code' => ['nullable', 'string', 'max:30', Rule::unique('locations', 'code')->ignore($location->id)],
        ]);

        $location->update($data);

        return redirect()
            ->route('admin.locations.index')
            ->with('success', "Lokasi {$location->name} berhasil diperbarui.");
    }

    /**
     * Hapus data lokasi dari master.
     */
    public function destroy(Location $location)
    {
        $name = $location->name;
        $location->delete();

        return redirect()
            ->route('admin.locations.index')
            ->with('success', "Lokasi {$name} berhasil dihapus.");
    }
}
