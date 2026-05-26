<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Portfolio;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __invoke(Request $request)
    {
        $featuredPortfolios = Portfolio::query()
            ->where('is_published', true)
            ->where('is_featured', true)
            ->with(['category', 'subcategory'])
            ->orderByDesc('id')
            ->limit(6)
            ->get();

        $featuredPackages = Package::query()
            ->where('is_active', true)
            ->where('is_featured', true)
            ->with('category')
            ->orderBy('sort_order')
            ->limit(3)
            ->get();

        return view('home', [
            'featuredPortfolios' => $featuredPortfolios,
            'featuredPackages' => $featuredPackages,
        ]);
    }
}
