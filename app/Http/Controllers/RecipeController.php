<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Item;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RecipeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $recipes = Recipe::with(['resultItem', 'ingredients'])->orderBy('name')->get();

        return view('recipes.index', compact('recipes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('recipes.create', [
            'recipe' => new Recipe(['result_quantity' => 1]),
            'results' => Item::whereIn('type', ['tool', 'weapon', 'armor'])->orderBy('name')->get(),
            'resources' => Item::where('type', 'resource')->orderBy('name')->get(),
            'selected' => [],
            'quantities' => [],
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $this->validateRecipe($request);

        $recipe = DB::transaction(function () use ($validated) {
            $recipe = Recipe::create([
                'name' => $validated['name'],
                'result_item_id' => $validated['result_item_id'],
                'result_quantity' => $validated['result_quantity'],
            ]);

            $recipe->ingredients()->attach($this->pivotMap($validated['ingredients']));

            return $recipe;
        });

        return redirect()->route('recipes.show', $recipe)->with('success', 'Рецепт успешно создан.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Recipe $recipe)
    {
        $recipe->load(['resultItem', 'ingredients']);

        $player = User::find(session('player_id')) ?? User::firstOrFail();
        $have = Inventory::where('player_id', $player->id)->pluck('quantity', 'item_id');

        return view('recipes.show', compact('recipe', 'player', 'have'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Recipe $recipe)
    {
        $recipe->load('ingredients');

        return view('recipes.edit', [
            'recipe' => $recipe,
            'results' => Item::whereIn('type', ['tool', 'weapon', 'armor'])->orderBy('name')->get(),
            'resources' => Item::where('type', 'resource')->orderBy('name')->get(),
            'selected' => $recipe->ingredients->pluck('id')->all(),
            'quantities' => $recipe->ingredients->pluck('pivot.quantity', 'id')->all()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Recipe $recipe) {
        $validated = $this->validateRecipe($request);

        DB::transaction(function () use ($validated, $recipe) {
            $recipe->update([
                'name' => $validated['name'],
                'result_item_id' => $validated['result_item_id'],
                'result_quantity' => $validated['result_quantity'],
            ]);

            $recipe->ingredients()->sync($this->pivotMap($validated['ingredients']));
        });

        return redirect()->route('recipes.show', $recipe)->with('success', 'Рецепт обновлен.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Recipe $recipe)
    {
        if ($recipe->craftLogs()->exists()) {
            return redirect()->route('recipes.index')->withErrors(['recipe' => 'Нельзя удалить рецепт, он уже использовался в крафте.']);
        }

        $recipe->delete();

        return redirect()->route('recipes.index')->with('success', 'Рецепт удалён.');
    }

    public function pivotMap(array $ingredients)
    {
        $map = [];

        foreach ($ingredients as $row) {
            $map[$row['id']] = ['quantity' => $row['quantity']];
        }

        return $map;
    }

    public function validateRecipe(Request $request)
    {
        if ($request->has('selected')) {
            $quantities = $request->input('quantities', []);
            $ingredients = [];

            foreach ($request->input('selected', []) as $id) {
                $ingredients[] = [
                    'id' => $id,
                    'quantity' => $quantities[$id] ?? 0,
                ];
            }

            $request->merge(['ingredients' => $ingredients]);
        }

        return $request->validate([
            'name' => 'required|string|max:255',
            'result_item_id' => ['required', 'integer', Rule::exists('items', 'id')->where(fn($query) => $query->whereIn('type', ['tool', 'weapon', 'armor']))],
            'result_quantity' => 'required|integer|min:1|max:1000',
            'ingredients' => ['required', 'array', 'min:1', function ($attribute, $value, $fail) {
                $ids = collect($value)->pluck('id')->filter();

                if ($ids->count() !== $ids->unique()->count()) {
                    $fail('Один и тот же ресурс нельзя указать в рецепте дважды.');
                }
            }],
            'ingredients.*.id' => ['required', 'integer', 'distinct', Rule::exists('items', 'id')->where(fn($query) => $query->where('type', 'resource'))],
            'ingredients.*.quantity' => 'required|integer|min:1|max:1000'
        ]);
    }
}
