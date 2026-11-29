<?php

namespace App\Http\Controllers;

use App\Http\Requests\StockMovementRequest;
use App\Models\Item;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StockMovementController extends Controller
{
    public function index(Request $request)
    {
        $query = StockMovement::with(['item', 'user'])->latest();

        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

        if ($request->filled('item_id')) {
            $query->where('item_id', $request->input('item_id'));
        }

        $movements = $query->paginate(15)->withQueryString();
        $items = Item::orderBy('item_code')->get();

        return view('movements.index', compact('movements', 'items'));
    }

    public function create(Request $request)
    {
        $items = Item::orderBy('item_code')->get();
        $selectedItemId = $request->query('item_id');
        $selectedType = $request->query('type', 'in');

        return view('movements.create', compact('items', 'selectedItemId', 'selectedType'));
    }

    public function store(StockMovementRequest $request)
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated) {
            StockMovement::create([
                'item_id'  => $validated['item_id'],
                'user_id'  => Auth::id(),
                'type'     => $validated['type'],
                'quantity' => $validated['quantity'],
                'note'     => $validated['note'] ?? null,
            ]);

            $item = Item::lockForUpdate()->findOrFail($validated['item_id']);

            if ($validated['type'] === 'in') {
                $item->increment('stock', $validated['quantity']);
            } else {
                $item->decrement('stock', $validated['quantity']);
            }
        });

        $label = $validated['type'] === 'in' ? '入庫' : '出庫';

        return redirect()
            ->route('movements.index')
            ->with('success', "{$label}を登録し、在庫数を更新しました。");
    }
}