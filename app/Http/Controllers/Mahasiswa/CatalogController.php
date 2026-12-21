<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Inventory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $inventories = Inventory::with(['category', 'location'])
            ->withAvailableStock()
            ->search($request->query('q'))
            ->filterCategory($request->query('category_id'))
            ->orderBy('name')
            ->paginate(9)
            ->withQueryString();

        return view('mahasiswa.catalog', [
            'inventories' => $inventories,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }
}
