<?php

namespace App\Http\Controllers;

use App\Domain\Stock\InsufficientStockException;
use App\Domain\Stock\StockMovementType;
use App\Http\Requests\StockMovementRequest;
use App\Models\Item;
use App\Services\StockMovementService;
use App\Services\StockReportService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class StockMovementController extends Controller
{
    public function index(Request $request, StockReportService $reports): Response
    {
        $filters = $this->filters($request);

        return Inertia::render('Movements/Index', [
            'movements' => $reports->movementPaginator($filters),
            'filters' => $filters,
            'items' => Item::query()->orderBy('name')->get(['id', 'name', 'code']),
        ]);
    }

    public function create(Request $request): Response
    {
        $selectedItem = $request->integer('item_id') ?: null;
        $selectedType = in_array($request->query('type'), ['masuk', 'keluar'], true)
            ? $request->query('type')
            : StockMovementType::Inbound->value;

        return Inertia::render('Movements/Create', [
            'items' => Item::query()
                ->orderBy('name')
                ->get(['id', 'code', 'name', 'unit', 'stock', 'minimum_stock']),
            'selectedItem' => $selectedItem,
            'selectedType' => $selectedType,
            'today' => today()->toDateString(),
        ]);
    }

    public function store(StockMovementRequest $request, StockMovementService $service): RedirectResponse
    {
        $data = $request->validated();
        $user = $request->user();

        if ($user === null) {
            abort(401);
        }

        $item = Item::query()->findOrFail((int) $data['item_id']);
        $type = StockMovementType::from($data['type']);

        try {
            $movement = $service->record(
                $item,
                $type,
                (int) $data['quantity'],
                $user,
                $data['note'] ?? null,
                Carbon::parse($data['moved_at']),
            );
        } catch (InsufficientStockException $exception) {
            // Custom exception ditangkap dan diubah menjadi pesan ramah pengguna.
            Inertia::flash('toast', [
                'type' => 'error',
                'message' => $exception->getMessage(),
            ]);

            return back()->withInput();
        }

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => sprintf(
                'Transaksi %s untuk %s berhasil dicatat. Stok sekarang %d %s.',
                strtolower($type->label()),
                $item->name,
                $movement->stock_after,
                $item->unit,
            ),
        ]);

        return to_route('movements.index');
    }

    /**
     * @return array<string, mixed>
     */
    private function filters(Request $request): array
    {
        return $request->validate([
            'item' => ['nullable', 'integer'],
            'type' => ['nullable', Rule::in(['masuk', 'keluar'])],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date'],
        ]);
    }
}
