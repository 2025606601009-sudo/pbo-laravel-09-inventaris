<?php

namespace App\Http\Controllers;

use App\Domain\Inventory\ItemCodeGenerator;
use App\Domain\Stock\StockAlert;
use App\Http\Requests\Item\CreateItemRequest;
use App\Http\Requests\Item\UpdateItemRequest;
use App\Models\Category;
use App\Models\Item;
use App\Models\Location;
use App\Models\Supplier;
use App\Services\ItemQueryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ItemController extends Controller
{
    public function index(Request $request, ItemQueryService $items): Response
    {
        $filters = $request->only(['q', 'category', 'location', 'status']);

        return Inertia::render('Items/Index', [
            'items' => $items->paginate($filters),
            'filters' => $filters,
            ...$this->formOptions(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Items/Create', [
            'suggestedCode' => ItemCodeGenerator::nextCode(),
            ...$this->formOptions(),
        ]);
    }

    public function store(CreateItemRequest $request): RedirectResponse
    {
        $item = Item::query()->create($request->validated());

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => "Barang {$item->name} berhasil ditambahkan.",
        ]);

        return to_route('items.show', $item);
    }

    public function show(Item $item): Response
    {
        $item->load(['category', 'supplier', 'location']);

        $alert = StockAlert::for($item);

        return Inertia::render('Items/Show', [
            'item' => $item,
            'alert' => [
                'is_low_stock' => $alert->isLowStock(),
                'is_out_of_stock' => $alert->isOutOfStock(),
                'minimum_stock' => $alert->minimumStock(),
                'shortage' => $alert->shortage(),
            ],
            'movements' => $item->stockMovements()
                ->with('user')
                ->latest('moved_at')
                ->latest('id')
                ->paginate(10),
        ]);
    }

    public function edit(Item $item): Response
    {
        $item->load(['category', 'supplier', 'location']);

        return Inertia::render('Items/Edit', [
            'item' => $item,
            ...$this->formOptions(),
        ]);
    }

    public function update(UpdateItemRequest $request, Item $item): RedirectResponse
    {
        $item->update($request->validated());

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => "Data barang {$item->name} berhasil diperbarui.",
        ]);

        return to_route('items.show', $item);
    }

    public function destroy(Item $item): RedirectResponse
    {
        if ($item->stockMovements()->exists()) {
            Inertia::flash('toast', [
                'type' => 'error',
                'message' => 'Barang tidak dapat dihapus karena sudah memiliki riwayat transaksi.',
            ]);

            return to_route('items.index');
        }

        $name = $item->name;
        $item->delete();

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => "Barang {$name} berhasil dihapus.",
        ]);

        return to_route('items.index');
    }

    /**
     * @return array<string, mixed>
     */
    private function formOptions(): array
    {
        return [
            'categories' => Category::query()->orderBy('name')->get(['id', 'name']),
            'suppliers' => Supplier::query()->orderBy('name')->get(['id', 'name']),
            'locations' => Location::query()->orderBy('name')->get(['id', 'name']),
        ];
    }
}
