<?php

namespace App\Http\Controllers\Admin;

use App\Events\OrderApproved;
use App\Events\OrderDelivered;
use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Order;
use App\Models\PageMetadata;
use App\Models\ProductVariant;
use App\Service\ShipStationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Inertia\Inertia;

class OrderController extends Controller
{
    // List all orders
    public function index()
{
    $orders = Order::with(['user', 'items', 'details'])
        ->orderBy('created_at', 'desc')
        ->get()
        ->map(function ($order) {
            return [
                'id' => $order->id,
                'date' => $order->created_at->format('F d, Y g:i A'),
                'customer' => $order->user->name ?? $order->details->full_name ?? 'Guest',
                'total' => number_format($order->total, 2),
                'payment_status' => $order->details->payment_status ?? 'Not paid',
                // 'fulfillment_status' => $order->fulfillment_status ?? 'N/A',
                'items' => $order->items->count(),
                'delivery_status' => $order->status ?? 'N/A',
                'delivery_method' => $order->shipping_method,
                'label_data' => $order->details->label_data ?? null,
                'tracking_number' => $order->details->tracking_number ?? 'not issued yet',
                'payment_method' => $order->payment_method,
                'paid_at' => optional($order->details)->paid_at,
            ];
        });

    return Inertia::render('Admin/Orders/Index', [
        'orders' => $orders,
    ]);
}


    // Show the form to create a new order
    public function create()
    {
        $variants = ProductVariant::with('product')->get();
        return Inertia::render('Admin/Orders/Create', [
            'variants' => $variants,
        ]);
    }
    public function edit(Order $order)
    {
        // dd($order->load(['details', 'items', 'items.product_variant']));
        return Inertia::render('Admin/Orders/Edit', [
            'order' => $order->load(['details', 'items', 'items.product_variant']),
        ]);
    }

    // Store a new order
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'items' => 'required|array',
            'total' => 'required|numeric',
            'payment_method' => 'required|string',
            'shipping_method' => 'required|string',
            'full_name' => 'required|string',
            'email' => 'required|email',
            'address1' => 'required|string',
            'address2' => 'nullable|string',
            'zip' => 'required|string',
            'city' => 'required|string',
            'state' => 'required|string',
            'country' => 'required|string',
            'payment_method' => 'required|string',
            'paypal_email' => 'required_if:payment_method,paypal|nullable|email',
            'shipping_method' => 'required|in:usps,fedex',
            'shipping_label_by_mail' => 'nullable|boolean',
            'usps_label_option' => 'nullable|string',
            'fedex_label_option' => 'nullable|string',
            'payment_status' => 'nullable|string',
            'package_dimensions' => 'nullable|string',
            'package_weight' => 'nullable|integer',
            'label_count' => 'nullable|integer',
            'manual_package' => 'boolean',
            'payment_details' => 'nullable',
        ]);
        // dd($request->all());
        // Create the order
        $order = Order::create([
            'user_id' => $request->user_id,
            'total' => $request->total,
            'payment_method' => $request->payment_method,
            'shipping_method' => $request->shipping_method,
            'status' => 'pending',
            'guest_hash'     => Str::random(32), // Add guest hash for public URL
        ]);


        // Add order items
        foreach ($request->items as $item) {
            $order->items()->create([
                'product_variant_id' => isset($item['variantId']) ? $item['variantId'] : $item['product_variant_id'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'subtotal' => $item['subtotal'],
            ]);
        }

        // Add order details
        $order->details()->create([
            'full_name' => $request->full_name,
            'email' => $request->email,
            'address1' => $request->address1,
            'address2' => $request->address2,
            'zip' => $request->zip,
            'city' => $request->city,
            'state' => $request->state,
            'country' => $request->country,
            'paypal_email' => $request->payment_method === 'paypal' ? $request->paypal_email : null,
            'shipping_label_by_mail' => $request->shipping_label_by_mail ?? false,
            'payment_status' => 'Unpaid',
            'usps_label_option' => $request->usps_label_option ?? null,
            'fedex_label_option' => $request->fedex_label_option ?? null,
            'package_dimensions' => $request->package_dimensions ?? null,
            'package_weight' => $request->package_weight ?? null,
            'label_count' => $request->label_count ?? null,
            'manual_package' => $request->manual_package ?? false,
            'payment_details' => $request->payment_details ? json_encode($request->payment_details) : null,

        ]);

        return redirect()->route('orders.index')->with('success', 'Order created successfully.');
    }

    public function show(Order $order)
    {
        $order->load(['items.product_variant', 'details']);

        return Inertia::render('Admin/Orders/Show', [
            'order' => $order,
            'variants' => $order->items, // Pass the items with product variants
        ]);
    }

    public function update(Request $request, Order $order)
    {
        // Validate the request
        $request->validate([
            'items' => 'required|array',
            'total' => 'required|numeric',
            'full_name' => 'required|string',
            'email' => 'required|email',
            'address1' => 'required|string',
            'address2' => 'nullable|string',
            'zip' => 'required|string',
            'city' => 'required|string',
            'state' => 'required|string',
            'country' => 'required|string',
            'payment_method' => 'required|string',
            'paypal_email' => 'required_if:payment_method,paypal|nullable|email',
            'shipping_method' => 'required|in:usps,fedex',
            'shipping_label_by_mail' => 'nullable|boolean',
            'usps_label_option' => 'nullable|string',
            'fedex_label_option' => 'nullable|string',
            'payment_status' => 'nullable|string',
            'paid_at' => 'nullable|date',
            'package_dimensions' => 'nullable|string',
            'package_weight' => 'nullable|integer',
            'label_count' => 'nullable|integer',
            'manual_package' => 'boolean',
            'payment_details' => 'nullable',
            'adjustments' => 'nullable',
        ]);

        // Prepare the details update data
        $detailsData = [
            'full_name'               => $request->full_name,
            'email'                   => $request->email,
            'address1'                => $request->address1,
            'address2'                => $request->address2,
            'zip'                     => $request->zip,
            'city'                    => $request->city,
            'state'                   => $request->state,
            'country'                 => $request->country,
            'paypal_email'            => $request->payment_method === 'paypal' ? $request->paypal_email : null,
            'shipping_label_by_mail'  => $request->shipping_label_by_mail ? $request->shipping_label_by_mail : false,
            'payment_status'          => $request->payment_status, // update the payment status
            'usps_label_option'       => $request->usps_label_option ?? null,
            'fedex_label_option'      => $request->fedex_label_option ?? null,
            'package_dimensions'      => $request->package_dimensions ?? null,
            'package_weight'          => $request->package_weight ?? null,
            'label_count'             => $request->label_count ?? null,
            'manual_package'          => $request->manual_package ?? false,
            'payment_details'         => $request->payment_details ? json_encode($request->payment_details) : null,
            'adjustments'             => $request->adjustments ? json_encode($request->adjustments) : null
        ];
        // dd($detailsData);
        if (strtolower($request->payment_status) === 'paid') {
            $detailsData['paid_at'] = now();
        } else {
            $detailsData['paid_at'] = null;
        }
        // Update order details and main order fields
        $order->details()->update($detailsData);

        $order->update([
            'total'           => $request->total,
            'payment_method'  => $request->payment_method,
            'shipping_method' => $request->shipping_method,
        ]);

        // Sync order items
        // 1. Get a list of item IDs that currently belong to the order.
        $existingItemIds = $order->items()->pluck('id')->toArray();

        // 2. Collect item ids coming from the request (if provided)
        $requestedItemIds = collect($request->items)
            ->pluck('id')
            ->filter() // remove null values for new items
            ->toArray();

        // 3. Delete order items that were removed on the form
        $toDelete = array_diff($existingItemIds, $requestedItemIds);
        if (!empty($toDelete)) {
            $order->items()->whereIn('id', $toDelete)->delete();
        }

        // 4. Loop through each request item and update or create
        foreach ($request->items as $item) {
            $data = [
                'product_variant_id' => $item['product_variant_id'] ?? $item['variantId'],
                'quantity'           => $item['quantity'],
                'price'              => $item['price'],
                'subtotal'           => $item['subtotal'],
            ];
            if (isset($item['id'])) {
                // Update existing item
                $order->items()->where('id', $item['id'])->update($data);
            } else {
                // Create new item
                $order->items()->create($data);
            }
        }

        // If order has been sent to ShipStation, update it there as well.
        if ($order->shipstation_order_id) {
            $shipStationService = new ShipStationService();
            // $shipStationService->listOrders();
            $shipStationService->updateOrder($order);
        }

        return redirect()->route('orders.index')->with('success', 'Order updated successfully.');
    }

    // Update order status
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,label_sent,in_transit,delivered,cancelled,paid',
        ]);
        $order->load('details');
        // Check if the status change has already been applied
        if ($request->status === 'approved' && $order->status === 'approved') {
            // return redirect()->back()->with('success', 'Order is already approved.');
            return redirect()->back()->withErrors([
                'error' => 'Order is already approved.'
            ]);
        }
        if ($request->status === 'shipped' && $order->status === 'shipped') {
            // return redirect()->back()->with('success', 'Order is already shipped.');
            return redirect()->back()->withErrors([
                'error' => 'Order is already shipped.'
            ]);
        }
        if ($request->status === 'paid' && $order->details->payment_status === 'paid') {
                return redirect()->back()->withErrors([
                    'error' => 'Order payment status is already paid.'
                ]);
        }
        if ($request->status === 'delivered' && $order->details->payment_status === 'delivered') {
            return redirect()->back()->withErrors([
                'error' => 'Order payment status is already paid.'
            ]);
    }

        $message = '';

        if ($request->status === 'paid') {

            // $order->update(['status' => $request->status]);

            $order = $order->load('user','details', 'items', 'items.product_variant');
            $order->details()->update([
                'payment_status' => 'paid',
                'paid_at' => now(),
            ]);
            OrderApproved::dispatch($order);
            $shipStationService = new ShipStationService();

            if (!$order->shipstation_order_id) {
                $shipStationOrder = $shipStationService->createOrder($order);

                if (!isset($shipStationOrder['orderId'])) {
                    return response()->json(['error' => 'Failed to create order in ShipStation'], 500);
                }

                // Save ShipStation order ID
                $order->update([
                    'shipstation_order_id' => $shipStationOrder['orderId'],
                    // 'status' => 'label_sent'
                ]);
                        // Auto-generate shipping label
                try {
                    // Step 2: Generate a shipping label based on shipping method
                    if ($order->shipping_method === 'fedex') {
                        $carrier = 'fedex';
                        $service = 'fedex_2day';
                    } else {
                        $carrier = 'stamps_com';
                        $service = 'usps_priority_mail';
                    }

                    if (($order->details->label_count ?? 1) > 1) {
                        // Generate two labels
                        $label1 = $shipStationService->createLabel($order, $carrier, $service, 'package');
                        $label2 = $shipStationService->createLabel($order, $carrier, $service, 'package');

                        $trackingNumbers = [$label1['trackingNumber'], $label2['trackingNumber']];
                        $labelData = [
                            'label1' => $label1['labelData'],
                            'label2' => $label2['labelData'],
                        ];

                        // Save tracking and label data as JSON
                        $order->details()->update([
                            'tracking_number' => implode(', ', $trackingNumbers),
                            'label_data'      => json_encode($labelData),
                        ]);
                    } else {
                        // Generate a single label
                        $label = $shipStationService->createLabel($order, $carrier, $service, 'package');
                        $order->details()->update([
                            'tracking_number' => $label['trackingNumber'],
                            // Store single label as JSON for consistency
                            'label_data'      => json_encode(['label1' => $label['labelData']]),
                        ]);
                    }                } catch (\Exception $e) {
                    Log::error('Label generation failed: '.$e->getMessage());
                }

            }
            $message = 'Order approved & paid successfully.';
        }

        // If status is shipped, call the ShipStation API to generate a shipping label.
        if ($request->status === 'shipped') {

            $order->update(['status' => $request->status]);

            $shipStationService = new ShipStationService();
            $carrierCode = $order->shipping_method === 'fedex' ? 'fedex' : 'stamps_com';
            $label = $shipStationService->markAsShipped($order->shipstation_order_id, $carrierCode, $order->details->tracking_number);
            if (!$label) {
                return redirect()->back()->withErrors([
                    'error' => 'Failed to ship your order.'
                ]);
            }
            $order->details()->update([
                'order_number' => $label['orderNumber'],
            ]);
            $message = 'Order shipped and status updated successfully.';
        }

        if ($request->status === 'completed') {
            $order->update(['status' => $request->status]);

            $order = $order->load('user','details', 'items', 'items.product_variant');
            OrderDelivered::dispatch($order);

        }

        // If status is paid, update payment status in order details and paid_at.
        // if ($request->status === 'paid') {
        //     $order->details()->update([
        //         'payment_status' => 'paid',
        //         'paid_at' => now(),
        //     ]);
        //     $message = 'Order payment status updated successfully.';
        // }

        return redirect()->route('orders.index')->with('success', 'Order status updated successfully. ' . $message);
    }

    public function destroy(Order $order)
    {
        $order->delete();
        $order->items()->delete();
        $order->details()->delete();
        return redirect()->route('orders.index')->with('success', 'Order deleted successfully.');
    }

    public function generateShippingLabel($orderId)
    {
        try {
            $order = Order::findOrFail($orderId);
            $order->load('details', 'items', 'items.product_variant');
            $shipStationService = new ShipStationService();

            // Step 1: Check if the order has a ShipStation ID
            if (!$order->shipstation_order_id) {
                $shipStationOrder = $shipStationService->createOrder($order);

                if (!isset($shipStationOrder['orderId'])) {
                    return response()->json(['error' => 'Failed to create order in ShipStation'], 500);
                }

                // Save ShipStation order ID
                $order->update([
                    'shipstation_order_id' => $shipStationOrder['orderId']
                ]);
            }

            // Step 2: Generate a shipping label based on shipping method
            if ($order->shipping_method === 'fedex') {
                $carrier = 'fedex';
                $service = 'fedex_2day';
            } else {
                $carrier = 'stamps_com';
                $service = 'usps_priority_mail';
            }

            if (($order->details->label_count ?? 1) > 1) {
                // Generate two labels
                $label1 = $shipStationService->createLabel($order, $carrier, $service, 'package');
                $label2 = $shipStationService->createLabel($order, $carrier, $service, 'package');

                $trackingNumbers = [$label1['trackingNumber'], $label2['trackingNumber']];
                $labelData = [
                    'label1' => $label1['labelData'],
                    'label2' => $label2['labelData'],
                ];

                // Save tracking and label data as JSON
                $order->details()->update([
                    'tracking_number' => implode(', ', $trackingNumbers),
                    'label_data'      => json_encode($labelData),
                ]);
            } else {
                // Generate a single label
                $label = $shipStationService->createLabel($order, $carrier, $service, 'package');
                $order->details()->update([
                    'tracking_number' => $label['trackingNumber'],
                    // Store single label as JSON for consistency
                    'label_data'      => json_encode(['label1' => $label['labelData']]),
                ]);
            }

            return Inertia::render('Admin/Orders/Index', [
                'tracking_number' => $order->details->tracking_number,
            ]);
        } catch (\Exception $ex) {
            return response()->json(['error' => 'An error occurred: ' . $ex->getMessage()], 500);
        }
    }
public function trackShipment($orderId)
{
    $order = Order::findOrFail($orderId);

    $shipStationService = new ShipStationService();
    $trackingInfo = $shipStationService->trackShipment($order->details->tracking_number);

    return response()->json($trackingInfo);
}

public function cancel(Order $order)
{

    // Validate order can be cancelled
    if ($order->status === 'cancelled') {
        abort(400, 'Order already cancelled');
    }

    // if (!$order->isCancellable()) {
    //     abort(400, 'Order cannot be cancelled at this stage');
    // }

    // Perform cancellation
    DB::transaction(function () use ($order) {
        $order->update([
            'status' => 'cancelled',
        ]);
        // $order->user->notify(new OrderCancelled($order));
    });

        $brands = Brand::all() ?? [];
        $metaDetails = PageMetadata::where('page_name', '/')->first();
        return Inertia::render('Home', [
            'brands' => $brands,
            'metaDetails' => $metaDetails,
        ]);
    }
}
