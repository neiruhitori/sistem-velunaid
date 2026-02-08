<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalGames = Game::count();
        $popularGames = Game::where('is_popular', true)->count();
        $activeGames = Game::where('is_active', true)->count();
        
        $recentGames = Game::latest()->take(5)->get();
        
        return view('admin.dashboard', compact('totalGames', 'popularGames', 'activeGames', 'recentGames'));
    }
}
