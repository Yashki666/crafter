<?php

namespace App\Http\Controllers;

use App\Models\CraftLog;
use App\Models\Inventory;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CraftController extends Controller
{
    public function store(Request $request) {
        $data = $request->validate(
            ['recipe_id' => 'required|integer|exists:recipes,id'],
            ['recipe_id.exists' => 'Рецепт не найден.'],
        );

        $recipe = Recipe::with(['ingredients', 'resultItem'])->findOrFail($data['recipe_id']);
        $player = User::find(session('player_id')) ?? User::firstOrFail();

        $error = $this->resourceError($player, $recipe, false);

        if ($error) {
            return back()->withErrors(['craft' => $error]);
        }

        try {
            DB::transaction(function () use ($player, $recipe) {
                $error = $this->resourceError($player, $recipe, true);

                if ($error) {
                    throw new \RuntimeException($error);
                }

                foreach ($recipe->ingredients as $ingredient) {
                    Inventory::where('player_id', $player->id)->where('item_id', $ingredient->id)->decrement('quantity', $ingredient->pivot->quantity);
                }

                $result = Inventory::firstOrNew([
                    'player_id' => $player->id,
                    'item_id' => $recipe->result_item_id,
                ]);
                $result->quantity = ($result->quantity ?? 0) + $recipe->result_quantity;
                $result->save();

                CraftLog::create([
                    'player_id' => $player->id,
                    'recipe_id' => $recipe->id,
                    'created_at' => now(),
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors(['craft' => $e->getMessage()]);
        }

        return redirect()->route('inventory.index')->with(
            'succes',
            "Предмет создан: {$recipe->resultItem->name} *{$recipe->result_quantity}"
        );
    }

    public function resourceError($player, $recipe, $lock) {
        $query = Inventory::where('player_id', $player->id)->whereIn('item_id', $recipe->ingredients->pluck('id'));

        if ($lock) {
            $query->lockForUpdate();
        }

        $have = $query->pluck('quantity', 'item_id');
        $parts = [];

        foreach ($recipe->ingredients as $ingredient) {
            $need = (int) $ingredient->pivot->quantity;
            $has = (int) $have->get($ingredient->id, 0);

            if ($has < $need) {
                $parts[] = "{$ingredient->name}: нужно {$need}, есть {$has}";
            }
        }

        return $parts ? 'Недостаточно ресурсов - ' . implode('; ', $parts) . '.' : null;
    }
}
