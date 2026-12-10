<?php

namespace App\Http\Controllers;

use App\Http\Requests\LocationRequest;
use App\Models\Location;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class LocationController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Locations/Index', [
            'locations' => Location::query()
                ->withCount('items')
                ->orderBy('name')
                ->paginate(10)
                ->withQueryString(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Locations/Create');
    }

    public function store(LocationRequest $request): RedirectResponse
    {
        $location = Location::query()->create($request->validated());

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => "Lokasi {$location->name} berhasil ditambahkan.",
        ]);

        return to_route('locations.index');
    }

    public function edit(Location $location): Response
    {
        return Inertia::render('Locations/Edit', [
            'location' => $location,
        ]);
    }

    public function update(LocationRequest $request, Location $location): RedirectResponse
    {
        $location->update($request->validated());

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => "Lokasi {$location->name} berhasil diperbarui.",
        ]);

        return to_route('locations.index');
    }

    public function destroy(Location $location): RedirectResponse
    {
        if ($location->items()->exists()) {
            Inertia::flash('toast', [
                'type' => 'error',
                'message' => 'Lokasi tidak dapat dihapus karena masih dipakai oleh barang.',
            ]);

            return to_route('locations.index');
        }

        $name = $location->name;
        $location->delete();

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => "Lokasi {$name} berhasil dihapus.",
        ]);

        return to_route('locations.index');
    }
}
