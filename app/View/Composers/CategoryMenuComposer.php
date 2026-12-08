<?php

namespace App\View\Composers;

use App\Services\Categories\CategoryMenu;
use Illuminate\View\View;

// Feeds the homepage category sidebar so no home page controller has to build the menu
final class CategoryMenuComposer
{
    public function __construct(private readonly CategoryMenu $menu) {}

    public function compose(View $view): void
    {
        $view->with('menuCategories', $this->menu->items());
    }
}
