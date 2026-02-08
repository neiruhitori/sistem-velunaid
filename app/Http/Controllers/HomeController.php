<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil game popular dari database dengan relasi gameMaster
        $popularGames = Game::with('gameMaster')->popular()->get();
        
        return view('home', compact('popularGames'));
    }

    public function product($slug)
    {
        // Cari game berdasarkan slug
        $game = Game::with(['gameMaster', 'products' => function($query) {
            $query->where('is_active', true)->orderBy('order')->orderBy('product_name');
        }])->where('slug', $slug)->where('is_active', true)->firstOrFail();

        // Ambil transaction type dari game master
        $transactionType = $game->gameMaster->transaction_type;
        
        // Grouping products by type
        $productsByType = $game->products->groupBy('product_type');

        return view('product', compact('game', 'transactionType', 'productsByType'));
    }

    public function checkTransaction()
    {
        return view('check-transaction');
    }

    public function contact()
    {
        return view('contact');
    }

    public function profile()
    {
        return view('profile');
    }

    public function updateProfile(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . auth()->id(),
            'password' => 'nullable|min:6|confirmed'
        ]);

        $user = auth()->user();
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        
        if (!empty($validated['password'])) {
            $user->password = bcrypt($validated['password']);
        }
        
        $user->save();

        return redirect()->route('profile')->with('success', 'Profile berhasil diupdate!');
    }
}
