<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\GameProduct;
use Illuminate\Http\Request;

class GameProductController extends Controller
{
    /**
     * Display a listing of the resource for a specific game
     */
    public function index(Game $game)
    {
        $products = $game->products()->orderBy('order')->orderBy('product_name')->paginate(20);
        return view('admin.game-products.index', compact('game', 'products'));
    }

    /**
     * Show the form for creating new products for a game
     */
    public function create(Game $game)
    {
        return view('admin.game-products.create', compact('game'));
    }

    /**
     * Store multiple newly created products in storage
     */
    public function store(Request $request, Game $game)
    {
        $validated = $request->validate([
            'products' => 'required|array|min:1',
            'products.*.product_type' => 'required|string|max:100',
            'products.*.product_name' => 'required|string|max:255',
            'products.*.price' => 'required|numeric|min:0',
            'products.*.description' => 'nullable|string',
            'products.*.is_active' => 'boolean',
            'products.*.order' => 'nullable|integer'
        ]);

        foreach ($validated['products'] as $index => $productData) {
            $productData['game_id'] = $game->id;
            $productData['is_active'] = isset($productData['is_active']) && $productData['is_active'] == '1';
            $productData['order'] = $productData['order'] ?? $index;
            
            GameProduct::create($productData);
        }

        return redirect()->route('admin.game-products.index', $game->id)
            ->with('success', 'Produk berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified product
     */
    public function edit(Game $game, GameProduct $product)
    {
        return view('admin.game-products.edit', compact('game', 'product'));
    }

    /**
     * Update the specified product in storage
     */
    public function update(Request $request, Game $game, GameProduct $product)
    {
        $validated = $request->validate([
            'product_type' => 'required|string|max:100',
            'product_name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
            'order' => 'nullable|integer'
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['order'] = $validated['order'] ?? 0;

        $product->update($validated);

        return redirect()->route('admin.game-products.index', $game->id)
            ->with('success', 'Produk berhasil diupdate!');
    }

    /**
     * Remove the specified product from storage
     */
    public function destroy(Game $game, GameProduct $product)
    {
        $product->delete();

        return redirect()->route('admin.game-products.index', $game->id)
            ->with('success', 'Produk berhasil dihapus!');
    }
}
