<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BuildingRequest;
use App\Models\Building;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BuildingController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Building::class);

        $search = trim((string) $request->input('search'));

        $buildings = Building::query()
            ->withCount('rooms')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($inner) use ($search) {
                    $inner->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->orderBy('code')
            ->paginate(10)
            ->withQueryString();

        return view('admin.buildings.index', compact('buildings'));
    }

    public function create(): View
    {
        $this->authorize('create', Building::class);

        return view('admin.buildings.form', ['building' => new Building(['floors' => 1, 'is_active' => true])]);
    }

    public function store(BuildingRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        Building::create($data);

        return redirect()
            ->route('admin.buildings.index')
            ->with('success', 'Data gedung berhasil ditambahkan.');
    }

    public function edit(Building $building): View
    {
        $this->authorize('update', $building);

        return view('admin.buildings.form', compact('building'));
    }

    public function update(BuildingRequest $request, Building $building): RedirectResponse
    {
        $this->authorize('update', $building);

        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        $building->update($data);

        return redirect()
            ->route('admin.buildings.index')
            ->with('success', 'Data gedung berhasil diperbarui.');
    }

    public function destroy(Building $building): RedirectResponse
    {
        $this->authorize('delete', $building);

        if ($building->rooms()->whereHas('bookings')->exists()) {
            return back()->with('error', 'Gedung tidak dapat dihapus karena memiliki ruangan dengan riwayat booking.');
        }

        $building->delete();

        return redirect()
            ->route('admin.buildings.index')
            ->with('success', 'Data gedung berhasil dihapus.');
    }
}
