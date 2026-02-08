<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GameMaster;
use Illuminate\Http\Request;

class GameMasterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $gameMasters = GameMaster::orderBy('order')->orderBy('name')->paginate(20);
        return view('admin.game-masters.index', compact('gameMasters'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.game-masters.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'nullable|string|max:500',
            'transaction_type' => 'required|string|max:50',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
            'order' => 'nullable|integer'
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['order'] = $validated['order'] ?? 0;

        GameMaster::create($validated);

        return redirect()->route('admin.game-masters.index')
            ->with('success', 'Master game berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(GameMaster $gameMaster)
    {
        return view('admin.game-masters.edit', compact('gameMaster'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, GameMaster $gameMaster)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'nullable|string|max:500',
            'transaction_type' => 'required|string|max:50',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
            'order' => 'nullable|integer'
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['order'] = $validated['order'] ?? 0;

        $gameMaster->update($validated);

        return redirect()->route('admin.game-masters.index')
            ->with('success', 'Master game berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(GameMaster $gameMaster)
    {
        $gameMaster->delete();

        return redirect()->route('admin.game-masters.index')
            ->with('success', 'Master game berhasil dihapus!');
    }
}
