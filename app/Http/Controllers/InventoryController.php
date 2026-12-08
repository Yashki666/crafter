<?php

namespace App\Http\Controllers;

use App\Models\CraftLog;
use App\Models\Inventory;
use App\Models\User;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index() {
        $player = User::find(session('player_id')) ?? User::firstOrFail();

        $inventories = Inventory::with('item')->where('player_id', $player->id)->get()->sortBy(fn ($row) => $row->item->type . '-' . $row->item->name)->values();

        $logs = CraftLog::with('recipe.resultItems')->where('player_id', $player->id)->orderByDesc('created_at')->limit(20)->get();

        return view('inventory.index', compact('player', 'inventories', 'logs'));
    }
}
