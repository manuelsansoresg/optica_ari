<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CatalogProduct;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'productsCount' => CatalogProduct::count(),
            'activeProductsCount' => CatalogProduct::active()->count(),
            'draftProductsCount' => CatalogProduct::where('status', CatalogProduct::STATUS_DRAFT)->count(),
        ]);
    }
}
