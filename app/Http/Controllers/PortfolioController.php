<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Portfolio;
use App\Models\Subcategory;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function __invoke(Request $request)
    {
        $categorySlug = $request->query('kategori');
        $subSlug = $request->query('subkategori');
        $type = $request->query('jenis');

        $activeCategory = $categorySlug
            ? Category::where('slug', $categorySlug)->first()
            : null;

        $activeSub = $subSlug && $activeCategory
            ? $activeCategory->subcategories()->where('slug', $subSlug)->first()
            : null;

        $portfolios = Portfolio::query()
            ->where('is_published', true)
            ->with(['category', 'subcategory'])
            ->when($activeCategory, fn ($q) => $q->where('category_id', $activeCategory->id))
            ->when($activeSub, fn ($q) => $q->where('subcategory_id', $activeSub->id))
            ->when(in_array($type, ['photo', 'video'], true), fn ($q) => $q->where('type', $type))
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(18)
            ->withQueryString();

        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->withCount(['portfolios' => fn ($q) => $q->where('is_published', true)])
            ->get();

        $subcategories = $activeCategory
            ? $activeCategory->subcategories()->where('is_active', true)->orderBy('sort_order')->get()
            : collect();

        return view('portfolio.index', compact(
            'portfolios', 'categories', 'subcategories',
            'activeCategory', 'activeSub', 'type'
        ));
    }
}
