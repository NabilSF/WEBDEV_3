<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLocationRequest;
use App\Http\Requests\UpdateLocationRequest;
use App\Models\Location;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class LocationController extends Controller
{
    public function index(Request $request): View
    {
        $keyword = trim((string) $request->query('q', ''));

        $locations = Location::query()
            ->when(Schema::hasTable('inventories'), function (Builder $query): void {
                $query->withCount('inventories');
            })
            ->when($keyword !== '', function (Builder $query) use ($keyword): void {
                $query->where(function (Builder $builder) use ($keyword): void {
                    $builder->where('name', 'like', "%{$keyword}%")
                        ->orWhere('room', 'like', "%{$keyword}%")
                        ->orWhere('description', 'like', "%{$keyword}%");
                });
            })
            ->orderBy('name')
            ->get();

        return view('locations.index', [
            'locations' => $locations,
        ]);
    }

    public function create(): View
    {
        return view('locations.create');
    }

    public function store(StoreLocationRequest $request): RedirectResponse
    {
        Location::create($request->validated());

        return redirect()
            ->route('locations.index')
            ->with('success', 'Data lokasi berhasil ditambahkan.');
    }

    public function edit(Location $location): View
    {
        return view('locations.edit', [
            'location' => $location,
        ]);
    }

    public function update(UpdateLocationRequest $request, Location $location): RedirectResponse
    {
        $location->update($request->validated());

        return redirect()
            ->route('locations.index')
            ->with('success', 'Data lokasi berhasil diperbarui.');
    }

    public function destroy(Location $location): RedirectResponse
    {
        if (Schema::hasTable('inventories') && $location->inventories()->exists()) {
            return redirect()
                ->route('locations.index')
                ->with('error', 'Lokasi tidak dapat dihapus karena masih digunakan oleh data inventaris.');
        }

        $location->delete();

        return redirect()
            ->route('locations.index')
            ->with('success', 'Data lokasi berhasil dihapus.');
    }
}
