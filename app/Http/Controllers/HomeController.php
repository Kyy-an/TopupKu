<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Game;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->with([
                'games' => function ($query) {
                    $query->where('is_active', true)
                        ->latest();
                }
            ])
            ->orderBy('title')
            ->get();

        $games = Game::query()
            ->where('is_active', true)
            ->whereHas('category', function ($query) {
                $query->where('is_active', true);
            })
            ->with('category:id,title,slug')
            ->latest()
            ->get();

        return view('page.home', compact(
            'categories',
            'games'
        ));
    }
}