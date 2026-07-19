<?php

namespace App\Http\Controllers;

use App\Models\Dish;

class HomeController extends Controller
{
    public function index()
    {
        $featuredDishes = Dish::with('category')
            ->where('is_featured', true)
            ->where('is_available', true)
            ->latest()
            ->take(6)
            ->get();

        return view('home', compact('featuredDishes'));
    }

    public function about()
    {
        return view('about');
    }

    public function gallery()
    {
        $galleryDishes = Dish::whereNotNull('image')
            ->where('is_available', true)
            ->latest()
            ->take(12)
            ->get();

        return view('gallery', compact('galleryDishes'));
    }
}
