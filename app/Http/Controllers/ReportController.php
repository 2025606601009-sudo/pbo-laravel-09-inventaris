<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\Location;
use App\Services\StockReportService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class ReportController extends Controller
{
    public function stock(Request $request, StockReportService $reports): Response
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:150'],
            'category' => ['nullable', 'integer'],
            'location' => ['nullable', 'integer'],
            'status' => ['nullable', Rule::in(['aman', 'menipis', 'habis'])],
        ]);

        return Inertia::render('Reports/Stock', [
            'summary' => $reports->stockSummary(),
            'items' => $reports->stockPaginator($filters),
            'filters' => $filters,
            'categories' => Category::query()->orderBy('name')->get(['id', 'name']),
            'locations' => Location::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function movements(Request $request, StockReportService $reports): Response
    {
        $filters = $request->validate([
            'item' => ['nullable', 'integer'],
            'type' => ['nullable', Rule::in(['masuk', 'keluar'])],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date'],
        ]);

        return Inertia::render('Reports/Movements', [
            'movements' => $reports->movementPaginator($filters),
            'totals' => $reports->movementTotals($filters),
            'filters' => $filters,
            'items' => Item::query()->orderBy('name')->get(['id', 'name', 'code']),
        ]);
    }
}
