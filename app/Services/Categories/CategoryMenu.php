<?php

namespace App\Services\Categories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Collection;

// Builds the homepage category menu from categories that have live listings
final class CategoryMenu
{
    // Main categories listed in the sidebar before the "View All Products" link
    private const MAX_MAIN = 8;

    // Main categories with their subcategories, branches without listings are left out
    public function items(): Collection
    {
        $byParent = Category::active()
            ->orderBy('name')
            ->get(['id', 'name', 'slug', 'icon', 'parent_id'])
            ->groupBy('parent_id');

        $counts = $this->listingCounts();

        return $byParent->get(null, collect())
            ->map(fn (Category $main) => $this->withTotals($main, $byParent, $counts))
            ->filter(fn (Category $main) => $main->menu_count > 0)
            ->sortByDesc('menu_count')
            ->take(self::MAX_MAIN)
            ->values();
    }

    // Attaches the listing total and the visible children to a category, counting everything nested under it
    private function withTotals(Category $category, Collection $byParent, Collection $counts): Category
    {
        $children = $byParent->get($category->id, collect())
            ->map(fn (Category $child) => $this->withTotals($child, $byParent, $counts))
            ->filter(fn (Category $child) => $child->menu_count > 0)
            ->values();

        $category->menu_count = ($counts[$category->id] ?? 0) + $children->sum('menu_count');
        $category->menu_children = $children;

        return $category;
    }

    // Live listings per category id in one query, the same rule the public product grid uses
    private function listingCounts(): Collection
    {
        return Product::query()
            ->publiclyVisible()
            ->selectRaw('category_id, COUNT(*) as total')
            ->groupBy('category_id')
            ->pluck('total', 'category_id');
    }
}