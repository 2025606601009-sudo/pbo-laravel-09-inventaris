<?php

namespace App\Http\Controllers;

use App\Http\Requests\SupplierRequest;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class SupplierController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Suppliers/Index', [
            'suppliers' => Supplier::query()
                ->withCount('items')
                ->orderBy('name')
                ->paginate(10)
                ->withQueryString(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Suppliers/Create');
    }

    public function store(SupplierRequest $request): RedirectResponse
    {
        $supplier = Supplier::query()->create($request->validated());

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => "Supplier {$supplier->name} berhasil ditambahkan.",
        ]);

        return to_route('suppliers.index');
    }

    public function edit(Supplier $supplier): Response
    {
        return Inertia::render('Suppliers/Edit', [
            'supplier' => $supplier,
        ]);
    }

    public function update(SupplierRequest $request, Supplier $supplier): RedirectResponse
    {
        $supplier->update($request->validated());

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => "Supplier {$supplier->name} berhasil diperbarui.",
        ]);

        return to_route('suppliers.index');
    }

    public function destroy(Supplier $supplier): RedirectResponse
    {
        if ($supplier->items()->exists()) {
            Inertia::flash('toast', [
                'type' => 'error',
                'message' => 'Supplier tidak dapat dihapus karena masih dipakai oleh barang.',
            ]);

            return to_route('suppliers.index');
        }

        $name = $supplier->name;
        $supplier->delete();

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => "Supplier {$name} berhasil dihapus.",
        ]);

        return to_route('suppliers.index');
    }
}
