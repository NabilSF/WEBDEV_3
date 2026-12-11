<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInventoryRequest;
use App\Http\Requests\UpdateInventoryRequest;
use App\Models\Category;
use App\Models\Inventory;
use App\Models\Location;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function index(Request $request): View
    {
        $inventories = Inventory::query()
            ->with(['category', 'location'])
            ->search($request->query('q'))
            ->filterCategory($request->query('category_id'))
            ->filterCondition($request->query('condition'))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('inventories.index', [
            'inventories' => $inventories,
            'categories' => Category::orderBy('name')->get(),
            'conditions' => Inventory::CONDITIONS,
        ]);
    }

    public function create(): View
    {
        return view('inventories.create', [
            'categories' => Category::orderBy('name')->get(),
            'locations' => Location::orderBy('name')->get(),
            'conditions' => Inventory::CONDITIONS,
        ]);
    }

    public function store(StoreInventoryRequest $request): RedirectResponse
    {
        Inventory::create($request->validated());

        return redirect()
            ->route('inventories.index')
            ->with('success', 'Data inventaris berhasil ditambahkan.');
    }

    public function show(Inventory $inventory): View
    {
        $inventory->load(['category', 'location']);

        return view('inventories.show', [
            'inventory' => $inventory,
        ]);
    }

    public function edit(Inventory $inventory): View
    {
        return view('inventories.edit', [
            'inventory' => $inventory,
            'categories' => Category::orderBy('name')->get(),
            'locations' => Location::orderBy('name')->get(),
            'conditions' => Inventory::CONDITIONS,
        ]);
    }

    public function update(UpdateInventoryRequest $request, Inventory $inventory): RedirectResponse
    {
        $inventory->update($request->validated());

        return redirect()
            ->route('inventories.index')
            ->with('success', 'Data inventaris berhasil diperbarui.');
    }

    public function destroy(Inventory $inventory): RedirectResponse
    {
        $inventory->delete();

        return redirect()
            ->route('inventories.index')
            ->with('success', 'Data inventaris berhasil dihapus.');
    }
}
