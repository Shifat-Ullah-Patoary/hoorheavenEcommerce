<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use App\Models\Product;
use App\Models\Category;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        // Validate date filters
        $filters = $request->validate([
            'from_date' => ['nullable', 'date_format:Y-m-d'],
            'to_date' => [
                'nullable',
                'date_format:Y-m-d',
                'after_or_equal:from_date',
            ],
        ]);

        // Default period: Current month
        $fromDate = Carbon::parse(
            $filters['from_date'] ?? now()->startOfMonth()->format('Y-m-d')
        )->startOfDay();

        $toDate = Carbon::parse(
            $filters['to_date'] ?? now()->format('Y-m-d')
        )->endOfDay();

        // Base order query for the selected period
        $periodOrders = Order::query()
            ->whereBetween('created_at', [$fromDate, $toDate]);

        // Total orders (including cancelled orders)
        $totalOrders = (clone $periodOrders)->count();

        // Completed orders
        $completedOrders = (clone $periodOrders)
            ->where('status', 'complete');

        $completedOrderCount = (clone $completedOrders)->count();

        // Realized revenue from completed orders only
        $totalRevenue = (float) (clone $completedOrders)->sum('total');

        // Products sold in completed orders
        $productsSold = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.status', 'complete')
            ->whereBetween('orders.created_at', [$fromDate, $toDate])
            ->sum('order_items.quantity');

        // Average order value
        $averageOrderValue = $completedOrderCount > 0
            ? $totalRevenue / $completedOrderCount
            : 0;

        // Order status breakdown
        $orderStatuses = (clone $periodOrders)
            ->select('status')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        // Sales chart
        // Daily for periods up to 31 days, monthly otherwise
        $useDailyChart = $fromDate->diffInDays($toDate) <= 31;

        $salesQuery = Order::query()
            ->where('status', 'complete')
            ->whereBetween('created_at', [$fromDate, $toDate]);

        if ($useDailyChart) {
            $salesData = $salesQuery
                ->selectRaw('DATE(created_at) as period')
                ->selectRaw('SUM(total) as revenue')
                ->groupBy('period')
                ->orderBy('period')
                ->get();

            $salesLabels = $salesData->map(
                fn($item) => Carbon::parse($item->period)->format('d M')
            );
        } else {
            $salesData = $salesQuery
                ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as period")
                ->selectRaw('SUM(total) as revenue')
                ->groupBy('period')
                ->orderBy('period')
                ->get();

            $salesLabels = $salesData->map(
                fn($item) => Carbon::createFromFormat('Y-m', $item->period)->format('M Y')
            );
        }

        $salesValues = $salesData->pluck('revenue')->map(
            fn($value) => (float) $value
        );

        // Top-selling products
        $topProducts = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.status', 'complete')
            ->whereBetween('orders.created_at', [$fromDate, $toDate])
            ->select('order_items.product_name')
            ->selectRaw('SUM(order_items.quantity) as units_sold')
            ->selectRaw(
                'SUM(order_items.price * order_items.quantity) as revenue'
            )
            ->groupBy('order_items.product_name')
            ->orderByDesc('units_sold')
            ->limit(5)
            ->get();

        // Recent orders
        $recentOrders = (clone $periodOrders)
            ->with('items')
            ->latest()
            ->limit(8)
            ->get();

        return view('admin.reports.index', [
            'fromDate' => $fromDate->format('Y-m-d'),
            'toDate' => $toDate->format('Y-m-d'),

            'totalRevenue' => $totalRevenue,
            'totalOrders' => $totalOrders,
            'productsSold' => $productsSold,
            'averageOrderValue' => $averageOrderValue,

            'completedOrderCount' => $completedOrderCount,
            'orderStatuses' => $orderStatuses,

            'salesLabels' => $salesLabels,
            'salesValues' => $salesValues,
            'chartType' => $useDailyChart ? 'Daily' : 'Monthly',

            'topProducts' => $topProducts,
            'recentOrders' => $recentOrders,
        ]);
    }


    // details sales report
    public function sales(Request $request): View
    {
        $filters = $request->validate([
            'period' => [
                'nullable',
                'in:today,last_7_days,this_month,last_month,custom',
            ],
            'from_date' => [
                'nullable',
                'required_if:period,custom',
                'date_format:Y-m-d',
            ],
            'to_date' => [
                'nullable',
                'required_if:period,custom',
                'date_format:Y-m-d',
                'after_or_equal:from_date',
            ],
        ]);

        $period = $filters['period'] ?? 'this_month';

        // Determine the report date range.
        switch ($period) {
            case 'today':
                $fromDate = now()->startOfDay();
                $toDate = now()->endOfDay();
                break;

            case 'last_7_days':
                $fromDate = now()->subDays(6)->startOfDay();
                $toDate = now()->endOfDay();
                break;

            case 'last_month':
                $fromDate = now()->subMonthNoOverflow()->startOfMonth();
                $toDate = now()->subMonthNoOverflow()->endOfMonth();
                break;

            case 'custom':
                $fromDate = Carbon::parse($filters['from_date'])->startOfDay();
                $toDate = Carbon::parse($filters['to_date'])->endOfDay();
                break;

            default:
                $fromDate = now()->startOfMonth();
                $toDate = now()->endOfDay();
                break;
        }

        // Only completed orders count as realized sales.
        $completedOrders = Order::query()
            ->where('status', 'complete')
            ->whereBetween('created_at', [$fromDate, $toDate]);

        $totalRevenue = (float) (clone $completedOrders)->sum('total');

        $totalOrders = (clone $completedOrders)->count();

        $averageOrderValue = $totalOrders > 0
            ? $totalRevenue / $totalOrders
            : 0;

        $productsSold = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.status', 'complete')
            ->whereBetween('orders.created_at', [$fromDate, $toDate])
            ->sum('order_items.quantity');

        // Use daily data for ranges up to 31 days.
        // Use monthly data for longer ranges.
        $useDailyData = $fromDate->diffInDays($toDate) <= 31;

        $salesQuery = Order::query()
            ->where('status', 'complete')
            ->whereBetween('created_at', [$fromDate, $toDate]);

        if ($useDailyData) {
            $salesData = $salesQuery
                ->selectRaw('DATE(created_at) as period')
                ->selectRaw('COUNT(*) as total_orders')
                ->selectRaw('SUM(total) as revenue')
                ->groupBy('period')
                ->orderBy('period')
                ->get();
        } else {
            $salesData = $salesQuery
                ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as period")
                ->selectRaw('COUNT(*) as total_orders')
                ->selectRaw('SUM(total) as revenue')
                ->groupBy('period')
                ->orderBy('period')
                ->get();
        }

        // Fill missing dates/months with zero values for a continuous chart.
        $salesData = $salesData->keyBy('period');

        $salesBreakdown = collect();

        if ($useDailyData) {
            $cursor = $fromDate->copy()->startOfDay();

            while ($cursor->lte($toDate)) {
                $key = $cursor->format('Y-m-d');
                $item = $salesData->get($key);

                $salesBreakdown->push([
                    'period' => $key,
                    'label' => $cursor->format('d M Y'),
                    'total_orders' => (int) ($item->total_orders ?? 0),
                    'revenue' => (float) ($item->revenue ?? 0),
                ]);

                $cursor->addDay();
            }
        } else {
            $cursor = $fromDate->copy()->startOfMonth();
            $lastMonth = $toDate->copy()->startOfMonth();

            while ($cursor->lte($lastMonth)) {
                $key = $cursor->format('Y-m');
                $item = $salesData->get($key);

                $salesBreakdown->push([
                    'period' => $key,
                    'label' => $cursor->format('M Y'),
                    'total_orders' => (int) ($item->total_orders ?? 0),
                    'revenue' => (float) ($item->revenue ?? 0),
                ]);

                $cursor->addMonth();
            }
        }

        $salesLabels = $salesBreakdown->pluck('label');
        $salesValues = $salesBreakdown->pluck('revenue');

        return view('admin.reports.sales', [
            'period' => $period,
            'fromDate' => $fromDate->format('Y-m-d'),
            'toDate' => $toDate->format('Y-m-d'),

            'totalRevenue' => $totalRevenue,
            'totalOrders' => $totalOrders,
            'productsSold' => $productsSold,
            'averageOrderValue' => $averageOrderValue,

            'salesLabels' => $salesLabels,
            'salesValues' => $salesValues,
            'salesBreakdown' => $salesBreakdown,

            'chartType' => $useDailyData ? 'Daily' : 'Monthly',
        ]);
    }

    public function orders(Request $request): View
    {
        $filters = $request->validate([
            'period' => [
                'nullable',
                'in:today,last_7_days,this_month,last_month,custom',
            ],
            'from_date' => [
                'nullable',
                'required_if:period,custom',
                'date_format:Y-m-d',
            ],
            'to_date' => [
                'nullable',
                'required_if:period,custom',
                'date_format:Y-m-d',
                'after_or_equal:from_date',
            ],
            'status' => [
                'nullable',
                'in:new,confirmed,shipped,complete,cancelled',
            ],
            'search' => [
                'nullable',
                'string',
                'max:100',
            ],
        ]);

        $period = $filters['period'] ?? 'this_month';
        $status = $filters['status'] ?? '';
        $search = trim($filters['search'] ?? '');

        // Determine the selected date range.
        switch ($period) {
            case 'today':
                $fromDate = now()->startOfDay();
                $toDate = now()->endOfDay();
                break;

            case 'last_7_days':
                $fromDate = now()->subDays(6)->startOfDay();
                $toDate = now()->endOfDay();
                break;

            case 'last_month':
                $lastMonth = now()->subMonthNoOverflow();

                $fromDate = $lastMonth->copy()->startOfMonth();
                $toDate = $lastMonth->copy()->endOfMonth();
                break;

            case 'custom':
                $fromDate = Carbon::parse($filters['from_date'])->startOfDay();
                $toDate = Carbon::parse($filters['to_date'])->endOfDay();
                break;

            default:
                $fromDate = now()->startOfMonth();
                $toDate = now()->endOfDay();
                break;
        }

        // All orders within the selected date range.
        $periodOrders = Order::query()
            ->whereBetween('created_at', [$fromDate, $toDate]);

        // Overall order statistics for the selected period.
        $totalOrders = (clone $periodOrders)->count();

        $statusCounts = (clone $periodOrders)
            ->select('status')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $newOrders = (int) ($statusCounts['new'] ?? 0);
        $confirmedOrders = (int) ($statusCounts['confirmed'] ?? 0);
        $shippedOrders = (int) ($statusCounts['shipped'] ?? 0);
        $completedOrders = (int) ($statusCounts['complete'] ?? 0);
        $cancelledOrders = (int) ($statusCounts['cancelled'] ?? 0);

        // Revenue is calculated only from completed orders.
        $completedRevenue = (float) (clone $periodOrders)
            ->where('status', 'complete')
            ->sum('total');

        // Build the order table query.
        $ordersQuery = (clone $periodOrders)
            ->with('items')
            ->when($status !== '', function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery
                        ->where('id', 'like', "%{$search}%")
                        ->orWhere('customer_name', 'like', "%{$search}%")
                        ->orWhere('mobile', 'like', "%{$search}%");
                });
            });

        $orders = $ordersQuery
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.reports.orders', [
            'period' => $period,
            'status' => $status,
            'search' => $search,

            'fromDate' => $fromDate->format('Y-m-d'),
            'toDate' => $toDate->format('Y-m-d'),

            'totalOrders' => $totalOrders,
            'newOrders' => $newOrders,
            'confirmedOrders' => $confirmedOrders,
            'shippedOrders' => $shippedOrders,
            'completedOrders' => $completedOrders,
            'cancelledOrders' => $cancelledOrders,

            'completedRevenue' => $completedRevenue,
            'statusCounts' => $statusCounts,

            'orders' => $orders,
        ]);
    }


    // Product & Inventory Report

    public function products(Request $request): View
    {
        // Validate filters.
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],

            'stock_status' => [
                'nullable',
                'in:in_stock,low_stock,out_of_stock',
            ],

            'category_id' => [
                'nullable',
                'integer',
                'exists:categories,id',
            ],
        ]);

        $search = trim($filters['search'] ?? '');
        $stockStatus = $filters['stock_status'] ?? '';
        $categoryId = $filters['category_id'] ?? '';

        // Overall inventory statistics.
        $totalProducts = Product::count();

        $activeProducts = Product::where('is_active', true)->count();

        $outOfStockProducts = Product::where('stock', '<=', 0)->count();

        $lowStockProducts = Product::where('stock', '>', 0)
            ->where('stock', '<=', 5)
            ->count();

        $totalUnitsInStock = (int) Product::sum('stock');

        // Estimated inventory value using current selling prices.
        $inventoryValue = (float) Product::query()
            ->selectRaw("
            SUM(
                COALESCE(stock, 0) *
                CASE
                    WHEN sale_price IS NOT NULL
                        AND sale_price > 0
                        AND sale_price < price
                    THEN sale_price
                    ELSE price
                END
            ) as inventory_value
        ")
            ->value('inventory_value');

        // Build the product table query.
        $productsQuery = Product::query()
            ->with('category');

        // Search by product name.
        $productsQuery->when($search !== '', function ($query) use ($search) {
            $query->where('name', 'like', "%{$search}%");
        });

        // Filter by category.
        $productsQuery->when($categoryId !== '', function ($query) use ($categoryId) {
            $query->where('category_id', $categoryId);
        });

        // Filter by stock status.
        $productsQuery->when($stockStatus === 'in_stock', function ($query) {
            $query->where('stock', '>', 5);
        });

        $productsQuery->when($stockStatus === 'low_stock', function ($query) {
            $query->where('stock', '>', 0)
                ->where('stock', '<=', 5);
        });

        $productsQuery->when($stockStatus === 'out_of_stock', function ($query) {
            $query->where('stock', '<=', 0);
        });

        // Paginate products.
        $products = $productsQuery
            ->orderBy('stock')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        // Categories for the category filter.
        $categories = Category::orderBy('name')->get();

        return view('admin.reports.products', [
            'search' => $search,
            'stockStatus' => $stockStatus,
            'categoryId' => $categoryId,

            'totalProducts' => $totalProducts,
            'activeProducts' => $activeProducts,
            'outOfStockProducts' => $outOfStockProducts,
            'lowStockProducts' => $lowStockProducts,
            'totalUnitsInStock' => $totalUnitsInStock,
            'inventoryValue' => $inventoryValue,

            'products' => $products,
            'categories' => $categories,
        ]);
    }

    // Category Report

    public function categories(Request $request): View
    {
        // Validate category report filters.
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category_type' => ['nullable', 'in:main,sub'],
            'status' => ['nullable', 'in:active,inactive'],
        ]);

        $search = trim($filters['search'] ?? '');
        $categoryType = $filters['category_type'] ?? '';
        $status = $filters['status'] ?? '';

        // Overall category statistics.
        $totalCategories = Category::count();

        $mainCategories = Category::whereNull('parent_id')->count();

        $subCategories = Category::whereNotNull('parent_id')->count();

        $activeCategories = Category::where('is_active', true)->count();

        // Get product statistics grouped by assigned category.
        $categoryStats = DB::table('products')
            ->select('category_id')
            ->selectRaw('COUNT(*) as product_count')
            ->selectRaw('SUM(COALESCE(stock, 0)) as total_stock')
            ->selectRaw("
            SUM(
                COALESCE(stock, 0) *
                CASE
                    WHEN sale_price IS NOT NULL
                        AND sale_price > 0
                        AND sale_price < price
                    THEN sale_price
                    ELSE price
                END
            ) as inventory_value
        ")
            ->whereNotNull('category_id')
            ->groupBy('category_id')
            ->get()
            ->keyBy('category_id');

        // Build the category query.
        $categoriesQuery = Category::query()
            ->with('parent');

        // Search category names.
        $categoriesQuery->when($search !== '', function ($query) use ($search) {
            $query->where('name', 'like', "%{$search}%");
        });

        // Filter main or subcategories.
        $categoriesQuery->when($categoryType === 'main', function ($query) {
            $query->whereNull('parent_id');
        });

        $categoriesQuery->when($categoryType === 'sub', function ($query) {
            $query->whereNotNull('parent_id');
        });

        // Filter active or inactive categories.
        $categoriesQuery->when($status === 'active', function ($query) {
            $query->where('is_active', true);
        });

        $categoriesQuery->when($status === 'inactive', function ($query) {
            $query->where('is_active', false);
        });

        $categories = $categoriesQuery
            ->orderByRaw('CASE WHEN parent_id IS NULL THEN 0 ELSE 1 END')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        // Attach each category's product statistics.
        $categories->getCollection()->transform(function ($category) use ($categoryStats) {
            $stats = $categoryStats->get($category->id);

            $category->report_product_count = (int) ($stats->product_count ?? 0);
            $category->report_total_stock = (int) ($stats->total_stock ?? 0);
            $category->report_inventory_value = (float) ($stats->inventory_value ?? 0);

            return $category;
        });

        return view('admin.reports.categories', [
            'search' => $search,
            'categoryType' => $categoryType,
            'status' => $status,
            'totalCategories' => $totalCategories,
            'mainCategories' => $mainCategories,
            'subCategories' => $subCategories,
            'activeCategories' => $activeCategories,
            'categories' => $categories,
        ]);
    }

    // Customer Report

    public function customers(Request $request): View
    {
        // Validate customer report filters.
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $search = trim($filters['search'] ?? '');

        // Identify customers using their mobile numbers.
        $customerQuery = DB::table('orders')
            ->whereNotNull('mobile')
            ->where('mobile', '!=', '')
            ->select('mobile')
            ->selectRaw('MAX(customer_name) as customer_name')
            ->selectRaw('COUNT(*) as total_orders')
            ->selectRaw("
            SUM(
                CASE
                    WHEN status = 'complete' THEN total
                    ELSE 0
                END
            ) as total_spent
        ")
            ->selectRaw("
            SUM(
                CASE
                    WHEN status = 'complete' THEN 1
                    ELSE 0
                END
            ) as completed_orders
        ")
            ->selectRaw('MIN(created_at) as first_order_at')
            ->selectRaw('MAX(created_at) as last_order_at')
            ->groupBy('mobile');

        // Search by customer name or mobile.
        $customerQuery->when($search !== '', function ($query) use ($search) {
            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('customer_name', 'like', "%{$search}%")
                    ->orWhere('mobile', 'like', "%{$search}%");
            });
        });

        // Overall customer statistics.
        $totalCustomers = DB::table('orders')
            ->whereNotNull('mobile')
            ->where('mobile', '!=', '')
            ->distinct()
            ->count('mobile');

        // Customers with more than one order.
        $repeatCustomers = DB::query()
            ->fromSub(function ($query) {
                $query->from('orders')
                    ->select('mobile')
                    ->whereNotNull('mobile')
                    ->where('mobile', '!=', '')
                    ->groupBy('mobile')
                    ->havingRaw('COUNT(*) > 1');
            }, 'repeat_customers')
            ->count();

        // Customers whose first order was placed this month.
        $newCustomers = DB::query()
            ->fromSub(function ($query) {
                $query->from('orders')
                    ->select('mobile')
                    ->selectRaw('MIN(created_at) as first_order_at')
                    ->whereNotNull('mobile')
                    ->where('mobile', '!=', '')
                    ->groupBy('mobile');
            }, 'customer_first_orders')
            ->where('first_order_at', '>=', Carbon::now()->startOfMonth())
            ->where('first_order_at', '<=', Carbon::now()->endOfMonth())
            ->count();

        // Revenue from completed orders only.
        $customerRevenue = (float) Order::where('status', 'complete')
            ->sum('total');

        // Paginated customer records.
        $customers = $customerQuery
            ->orderByDesc('last_order_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.reports.customers', [
            'search' => $search,
            'totalCustomers' => $totalCustomers,
            'repeatCustomers' => $repeatCustomers,
            'newCustomers' => $newCustomers,
            'customerRevenue' => $customerRevenue,
            'customers' => $customers,
        ]);
    }

    // financial report


    public function financial(Request $request): View
    {
        // Validate report filters.
        $filters = $request->validate([
            'period' => [
                'nullable',
                'in:today,last_7_days,this_month,last_month,custom',
            ],
            'from_date' => ['nullable', 'date', 'required_if:period,custom'],
            'to_date' => [
                'nullable',
                'date',
                'after_or_equal:from_date',
                'required_if:period,custom',
            ],
        ]);

        $period = $filters['period'] ?? 'this_month';

        // Determine the selected date range.
        switch ($period) {
            case 'today':
                $fromDate = Carbon::today();
                $toDate = Carbon::today();
                break;

            case 'last_7_days':
                $fromDate = Carbon::today()->subDays(6);
                $toDate = Carbon::today();
                break;

            case 'last_month':
                $fromDate = Carbon::now()->subMonthNoOverflow()->startOfMonth();
                $toDate = Carbon::now()->subMonthNoOverflow()->endOfMonth();
                break;

            case 'custom':
                $fromDate = Carbon::parse($filters['from_date'])->startOfDay();
                $toDate = Carbon::parse($filters['to_date'])->endOfDay();
                break;

            case 'this_month':
            default:
                $fromDate = Carbon::now()->startOfMonth();
                $toDate = Carbon::now()->endOfMonth();
                break;
        }

        // Base query for orders within the selected period.
        $periodOrders = Order::whereBetween('created_at', [
            $fromDate,
            $toDate,
        ]);

        // Completed order statistics.
        $completedOrders = (clone $periodOrders)
            ->where('status', 'complete');

        $completedOrderCount = (clone $completedOrders)->count();

        $completedRevenue = (float) (clone $completedOrders)->sum('total');

        $averageOrderValue = $completedOrderCount > 0
            ? $completedRevenue / $completedOrderCount
            : 0;

        // Orders still being processed.
        $pendingOrders = (clone $periodOrders)
            ->whereIn('status', ['new', 'confirmed', 'shipped']);

        $pendingOrderCount = (clone $pendingOrders)->count();

        $pendingOrderValue = (float) (clone $pendingOrders)->sum('total');

        // Cancelled orders.
        $cancelledOrders = (clone $periodOrders)
            ->where('status', 'cancelled');

        $cancelledOrderCount = (clone $cancelledOrders)->count();

        $cancelledOrderValue = (float) (clone $cancelledOrders)->sum('total');

        // Overall order statistics.
        $totalOrderCount = (clone $periodOrders)->count();

        $totalOrderValue = (float) (clone $periodOrders)->sum('total');

        // Completed revenue grouped by date.
        $revenueBreakdown = (clone $completedOrders)
            ->selectRaw('DATE(created_at) as report_date')
            ->selectRaw('COUNT(*) as order_count')
            ->selectRaw('SUM(total) as revenue')
            ->groupByRaw('DATE(created_at)')
            ->orderBy('report_date')
            ->get();

        return view('admin.reports.financial', [
            'period' => $period,
            'fromDate' => $fromDate,
            'toDate' => $toDate,

            'completedOrderCount' => $completedOrderCount,
            'completedRevenue' => $completedRevenue,
            'averageOrderValue' => $averageOrderValue,

            'pendingOrderCount' => $pendingOrderCount,
            'pendingOrderValue' => $pendingOrderValue,

            'cancelledOrderCount' => $cancelledOrderCount,
            'cancelledOrderValue' => $cancelledOrderValue,

            'totalOrderCount' => $totalOrderCount,
            'totalOrderValue' => $totalOrderValue,

            'revenueBreakdown' => $revenueBreakdown,
        ]);
    }

    // Delivery Report


    public function delivery(Request $request): View
    {
        // Validate report filters.
        $filters = $request->validate([
            'period' => [
                'nullable',
                'in:today,last_7_days,this_month,last_month,custom',
            ],
            'from_date' => ['nullable', 'date', 'required_if:period,custom'],
            'to_date' => [
                'nullable',
                'date',
                'after_or_equal:from_date',
                'required_if:period,custom',
            ],
            'status' => [
                'nullable',
                'in:new,confirmed,shipped,complete,cancelled',
            ],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $period = $filters['period'] ?? 'this_month';
        $status = $filters['status'] ?? '';
        $search = trim($filters['search'] ?? '');

        // Determine the selected date range.
        switch ($period) {
            case 'today':
                $fromDate = Carbon::today();
                $toDate = Carbon::today();
                break;

            case 'last_7_days':
                $fromDate = Carbon::today()->subDays(6);
                $toDate = Carbon::today();
                break;

            case 'last_month':
                $fromDate = Carbon::now()->subMonthNoOverflow()->startOfMonth();
                $toDate = Carbon::now()->subMonthNoOverflow()->endOfMonth();
                break;

            case 'custom':
                $fromDate = Carbon::parse($filters['from_date'])->startOfDay();
                $toDate = Carbon::parse($filters['to_date'])->endOfDay();
                break;

            case 'this_month':
            default:
                $fromDate = Carbon::now()->startOfMonth();
                $toDate = Carbon::now()->endOfMonth();
                break;
        }

        // Base query for orders placed during the selected period.
        $periodOrders = Order::whereBetween('created_at', [
            $fromDate,
            $toDate,
        ]);

        // Overall fulfillment statistics.
        $totalOrders = (clone $periodOrders)->count();

        $newOrders = (clone $periodOrders)
            ->where('status', 'new')
            ->count();

        $confirmedOrders = (clone $periodOrders)
            ->where('status', 'confirmed')
            ->count();

        $shippedOrders = (clone $periodOrders)
            ->where('status', 'shipped')
            ->count();

        $completedOrders = (clone $periodOrders)
            ->where('status', 'complete')
            ->count();

        $cancelledOrders = (clone $periodOrders)
            ->where('status', 'cancelled')
            ->count();

        // Order values grouped by fulfillment status.
        $newOrderValue = (float) (clone $periodOrders)
            ->where('status', 'new')
            ->sum('total');

        $confirmedOrderValue = (float) (clone $periodOrders)
            ->where('status', 'confirmed')
            ->sum('total');

        $shippedOrderValue = (float) (clone $periodOrders)
            ->where('status', 'shipped')
            ->sum('total');

        $completedOrderValue = (float) (clone $periodOrders)
            ->where('status', 'complete')
            ->sum('total');

        $cancelledOrderValue = (float) (clone $periodOrders)
            ->where('status', 'cancelled')
            ->sum('total');

        // Build the order table query.
        $ordersQuery = (clone $periodOrders);

        $ordersQuery->when($status !== '', function ($query) use ($status) {
            $query->where('status', $status);
        });

        $ordersQuery->when($search !== '', function ($query) use ($search) {
            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('customer_name', 'like', "%{$search}%")
                    ->orWhere('mobile', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");

                if (is_numeric($search)) {
                    $subQuery->orWhere('id', (int) $search);
                }
            });
        });

        $orders = $ordersQuery
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.reports.delivery', [
            'period' => $period,
            'status' => $status,
            'search' => $search,
            'fromDate' => $fromDate,
            'toDate' => $toDate,

            'totalOrders' => $totalOrders,
            'newOrders' => $newOrders,
            'confirmedOrders' => $confirmedOrders,
            'shippedOrders' => $shippedOrders,
            'completedOrders' => $completedOrders,
            'cancelledOrders' => $cancelledOrders,

            'newOrderValue' => $newOrderValue,
            'confirmedOrderValue' => $confirmedOrderValue,
            'shippedOrderValue' => $shippedOrderValue,
            'completedOrderValue' => $completedOrderValue,
            'cancelledOrderValue' => $cancelledOrderValue,

            'orders' => $orders,
        ]);
    }
}
