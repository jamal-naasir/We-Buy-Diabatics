<?php

namespace App\Http\Controllers;

use App\Models\User;
use Inertia\Inertia;
use App\Models\Brand;
use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use App\Models\PageMetadata;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class HomeController extends Controller
{
    public function index()
    {
        $brands = Brand::all() ?? [];
        $metaDetails = PageMetadata::where('page_name', '/')->first();
        return Inertia::render('Home', [
            'brands' => $brands,
            'metaDetails' => $metaDetails,
        ]);
    }

    public function about()
    {
        $metaDetails = PageMetadata::where('page_name', 'about')->first();
        return Inertia::render('About'
        , [
            'metaDetails' => $metaDetails,
        ]);
    }

    public function faqs()
    {
        $metaDetails = PageMetadata::where('page_name', 'faqs')->first();
        return Inertia::render('Faqs', [
            'metaDetails' => $metaDetails,
        ]);
    }

    public function checkout()
    {
        $metaDetails = PageMetadata::where('page_name', 'checkout')->first();
        return Inertia::render('Checkout', [
            'metaDetails' => $metaDetails,
        ]);
    }

    public function terms()
    {
        $metaDetails = PageMetadata::where('page_name', 'terms')->first();
        return Inertia::render('Terms', [
            'metaDetails' => $metaDetails,
        ]);
    }
    public function sms_terms()
    {
        $metaDetails = PageMetadata::where('page_name', 'sms-terms')->first();
        return Inertia::render('SmsTerms', [
            'metaDetails' => $metaDetails,
        ]);
    }
    public function privacy_policy()
    {
        $metaDetails = PageMetadata::where('page_name', 'privacy-policy')->first();
        return Inertia::render('PrivacyPolicy', [
            'metaDetails' => $metaDetails,
        ]);
    }

    public function contact()
    {
        $metaDetails = PageMetadata::where('page_name', 'contact')->first();
        return Inertia::render('Contact', [
            'metaDetails' => $metaDetails,
        ]);
    }


    public function dashboard()
    {
        $user = auth()->user();

        if ($user->type == 2) {
            $metrics = [
                'totalEarnings' => Order::where('user_id', $user->id)->where('status', 'completed')->sum('total') ?? 0,
                'ordersInProgress' => Order::where('user_id', $user->id)->whereIn('status', ['pending', 'shipped'])->count() ?? 0,
                'ordersCompleted' => Order::where('user_id', $user->id)->where('status', 'completed')->count() ?? 0,
            ];
        } else {
            $metrics = [
                'totalOrders' => Order::count() ?? 0,
                'totalCustomers' => User::where('type', 2)->count() ?? 0,
                'ordersByStatus' => [
                    'pending' => Order::where('status', 'pending')->count() ?? 0,
                    'shipped' => Order::where('status', 'shipped')->count() ?? 0,
                    'completed' => Order::where('status', 'completed')->count() ?? 0,
                ],
                'analyticsOverview' => [
                    'revenue' => Order::where('status', 'completed')->sum('total') ?: 0,
                    'averageOrderValue' => Order::where('status', 'completed')->avg('total') ?: 0,
                ],
            ];
        }
        // dd($metrics, $user);
        return inertia('Dashboard', [
            'metrics' => $metrics,
        ]);
    }

    public function brands()
    {
        $brands = Brand::all();
        $metaDescription = $brands->pluck('meta_description')->filter()->join(', ');
        $metaTags = $brands->pluck('meta_tags')->filter()->filter()->join(', ');
        $metaDetails = PageMetadata::where('page_name', 'brands')->first();

        return Inertia::render('Brand', [
            'brands' => $brands,
            'meta_description' => $metaDescription ?: 'Browse all available brands in our store.',
            'meta_tags' => $metaTags ?: 'Browse all available brands in our store.',
            'metaDetails' => $metaDetails,
        ]);
    }

    public function BrandProducts(Brand $brand)
    {
        $products = $brand->products()->where('status', 1)->with('variants','category')->get() ?? [];
        // dd($products);
        $metaDescription = $brand->meta_description;
        $metaTags = $brand->meta_tags; // Flatten multiple product meta_tags into a single array

        return Inertia::render('Products', [
            'products' => $products,
            'brandName' => $brand->name,
            'meta_description' => $metaDescription ?: "Browse all available products of {$brand->name} in our store.",
            'meta_tags' => $metaTags  ?: "Browse all available products of {$brand->name} in our store.",

        ]);
    }

    public function ProductVariants(Product $product)
    {
        // dd($product->slug);
        $variants = $product->variants()->get();
        $metaDescription = $product->meta_description;
        $metaTags = $product->meta_tags; // Convert JSON string to PHP array

        return Inertia::render('Variants', [
            'variants' => $variants->load('expiries'),
            'productName' => $product->name,
            'meta_description' => $metaDescription ?: "Browse all available variants of {$product->name} in our store.",
            'meta_tags' => $metaTags ?: "Browse all available variants of {$product->name} in our store.",
        ]);
    }
    public function customer_orders()
    {
        // $orders = Order::where('user_id', Auth::id())->get();

        $orders = Order::with(['user', 'items', 'details'])
        ->where('user_id', Auth::id())
        ->orderBy('created_at', 'desc')
        ->get()
        ->map(function ($order) {
            return [
                'id' => $order->id,
                'date' => $order->created_at->format('F d, Y g:i A'),
                'customer' => $order->user->name ?? $order->details->full_name ?? 'Guest',
                'total' => number_format($order->total, 2),
                'payment_status' => $order->payment_status,
                'fulfillment_status' => $order->fulfillment_status,
                'items' => $order->items->count(),
                'delivery_status' => $order->status ?? 'N/A',
                'delivery_method' => $order->shipping_method,
                'payment_details' => json_decode($order->details->payment_details) ?? 'N/A',
                'payment_status' => $order->details->payment_status,
            ];
        });
        // dd($orders);
        return Inertia::render('Customer/Orders', [
            'orders' => $orders,
        ]);
    }
    public function confirm_orders(Order $order)
    {
        $order->load(['items.product_variant','details']);
        $brands = Brand::all();
        // Load products with variants and their expiries
        $products = Product::all();
        $formattedProducts = $products->load('variants.expiries')->map(function($product) {
            return [
                'brand_id' => $product->brand_id,
                'variants' => $product->variants->flatMap(function($variant) use ($product) {
                    if ($variant->expiries && $variant->expiries->count()) {
                        return $variant->expiries->map(function($expiry) use ($product, $variant) {
                            return [
                                'id'    => $variant->id, // Optionally combine IDs if needed: "{$variant->id}-{$expiry->id}"
                                'label' => "{$product->name} - {$variant->type} - {$expiry->expiry_duration}",
                                'price' => $expiry->price,
                            ];
                        });
                    } else {
                        // If no expiry exists, return the variant as-is
                        return [
                            [
                                'id'    => $variant->id,
                                'label' => "{$product->name} - {$variant->type}",
                                'price' => $variant->price,
                            ]
                        ];
                    }
                })->values(), // Flatten the variants collection
            ];
        });

        return Inertia::render('OrderConfirmation', [
            'order'    => $order,
            'brands'   => $brands,
            'products' => $formattedProducts,
        ]);
    }
        public function orders_show(Order $order)
    {
        $order->load(['items.product_variant','details']);
        // dd($order);
        return Inertia::render('Customer/Show', [
            'order' => $order,
            'variants' => $order->load('items.product_variant')->items,
        ]);
    }

    public function CategoryProducts(Category $category)
    {
        $products = $category->products()->where('status', 1)->with('variants')->get();
        $metaDescription = $category->meta_description;
        $metaTags = $category->meta_tags;

        return Inertia::render('CategoryProducts', [
            'products' => $products,
            'categoryName' => $category->name,
            'meta_description' => $metaDescription ?: "Browse all available products in {$category->name} category.",
            'meta_tags' => $metaTags ?: "Browse all available products in {$category->name} category.",
        ]);
    }

    public function generatePDF(Order $order) {
        $pdf = Pdf::loadView('pdf', ['order' => $order]);
        return $pdf->download('Order_'.$order->id.'.pdf');
    }

}
