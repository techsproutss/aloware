<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Prospect;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Get total products and growth
        $totalProducts = Product::count();
        $productsGrowth = $this->calculateGrowth('products');

        // Get total leads (prospects) and growth
        $totalLeads = Prospect::count();
        $leadsGrowth = $this->calculateGrowth('prospects');

        // Get active categories and growth
        $totalCategories = ProductCategory::where('status', true)->count();
        $categoriesGrowth = $this->calculateGrowth('product_categories');

        // Get product views (if you have view tracking)
        $totalViews = Product::sum('views'); // Assuming you have a views column
        $previousViews = Product::where('created_at', '<', now()->subWeek())->sum('views');
        $viewsGrowth = $previousViews > 0 ? (($totalViews - $previousViews) / $previousViews) * 100 : 0;

        // Get latest leads
        $latestLeads = Prospect::latest()
            ->take(4)
            ->get();

        // Get recent products
        $recentProducts = Product::with(['category'])
            ->latest()
            ->take(4)
            ->get();

        // Get leads data for chart
        $leadsData = $this->getLeadsChartData();

        // Get categories distribution
        $categoriesData = $this->getCategoriesDistribution();

        return view('admin.pages.dashboard', compact(
            'totalProducts',
            'productsGrowth',
            'totalLeads',
            'leadsGrowth',
            'totalCategories',
            'categoriesGrowth',
            'totalViews',
            'viewsGrowth',
            'latestLeads',
            'recentProducts',
            'leadsData',
            'categoriesData'
        ));
    }

    private function calculateGrowth($table)
    {
        $now = now();
        $lastWeek = now()->subWeek();

        $currentCount = DB::table($table)
            ->whereBetween('created_at', [$lastWeek, $now])
            ->count();

        $previousCount = DB::table($table)
            ->whereBetween('created_at', [$lastWeek->copy()->subWeek(), $lastWeek])
            ->count();

        if ($previousCount == 0) {
            return $currentCount > 0 ? 100 : 0;
        }

        return (($currentCount - $previousCount) / $previousCount) * 100;
    }

    private function getLeadsChartData()
    {
        // Get last 7 months of leads
        $leads = Prospect::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, COUNT(*) as count')
            ->groupBy('month')
            ->orderBy('month', 'DESC')
            ->take(7)
            ->get()
            ->reverse();

        return [
            'labels' => $leads->pluck('month')->map(function ($month) {
                return Carbon::createFromFormat('Y-m', $month)->format('M');
            }),
            'data' => $leads->pluck('count')
        ];
    }

    private function getCategoriesDistribution()
    {
        $categories = ProductCategory::withCount('products')
            ->having('products_count', '>', 0)
            ->get();

        return [
            'labels' => $categories->pluck('name'),
            'data' => $categories->pluck('products_count')
        ];
    }
}
