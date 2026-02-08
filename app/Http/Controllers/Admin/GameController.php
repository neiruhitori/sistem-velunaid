<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\GameMaster;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GameController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $games = Game::with('gameMaster')->orderBy('order', 'asc')->paginate(10);
        return view('admin.games.index', compact('games'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $gameMasters = GameMaster::active()->get();
        return view('admin.games.create', compact('gameMasters'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'game_master_id' => 'required|exists:game_masters,id',
            'name' => 'required|string|max:255',
            'image' => 'nullable|url',
            'description' => 'nullable|string',
            'is_popular' => 'boolean',
            'is_active' => 'boolean',
            'order' => 'nullable|integer|min:0'
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_popular'] = $request->has('is_popular');
        $validated['is_active'] = $request->has('is_active');

        Game::create($validated);

        return redirect()->route('admin.games.index')->with('success', 'Game berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Game $game)
    {
        $gameMasters = GameMaster::active()->get();
        return view('admin.games.edit', compact('game', 'gameMasters'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Game $game)
    {
        $validated = $request->validate([
            'game_master_id' => 'required|exists:game_masters,id',
            'name' => 'required|string|max:255',
            'image' => 'nullable|url',
            'description' => 'nullable|string',
            'is_popular' => 'boolean',
            'is_active' => 'boolean',
            'order' => 'nullable|integer|min:0'
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_popular'] = $request->has('is_popular');
        $validated['is_active'] = $request->has('is_active');

        $game->update($validated);

        return redirect()->route('admin.games.index')->with('success', 'Game berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Game $game)
    {
        $game->delete();
        return redirect()->route('admin.games.index')->with('success', 'Game berhasil dihapus!');
    }
}
