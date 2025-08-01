<?php

namespace App\Http\Controllers;

use App\Models\User;
use Inertia\Inertia;
use App\Models\Brand;
use App\Models\Order;
use App\Models\Product;
use App\Models\OrderItem;
use App\Models\OrderDetail;
use Illuminate\Support\Str;
use App\Events\OrderCreated;
use Illuminate\Http\Request;
use App\Events\OrderManualPackage;
use App\Service\ShipStationService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;


class CheckoutController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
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
            'paypal_email' => 'required_if:payment_method,paypal|email|nullable',
            'shipping_label_by_mail' => 'boolean',
            'usps_label_option' => 'nullable|string',
            'fedex_label_option' => 'nullable|string',
            'package_dimensions' => 'nullable|string',
            'package_weight' => 'nullable|integer',
            'label_count' => 'nullable|integer',
            'manual_package' => 'boolean',
            'payment_details' => 'nullable',
            'password' => 'nullable|string|min:8',
            'password_confirmation' => 'nullable|string|same:password',
        ]);


        try {
            $existingGuest = false;
            $isGuestOrder = false;
            // If user is not authenticated, register or login them accordingly
            if (!Auth::check()) {
                $user = User::where('email', $request->email)->first();
                if ($user) {
                    // If a non‑guest account exists then force login flow
                    if ($user->type != 2) {
                        session()->flash('error', 'An account with this email already exists. Please log in to continue.');
                        return redirect()->route('login')->withInput(['email' => $request->email]);
                    }
                    // If user exists and is guest, flag so we can redirect them to login after order creation.
                    $existingGuest = true;
                    Auth::login($user);
                } else {
                    // Create a new user using provided password if available, else generate random for guest.
                    if (!empty($request->password)) {
                        $user = User::create([
                            'name'     => $request->full_name,
                            'email'    => $request->email,
                            'password' => Hash::make($request->password),
                            'type'     => 2, // guest customer (or account created with password)
                        ]);
                        event(new Registered($user));
                        Auth::login($user);
                    } else {
                        $user = User::create([
                            'name'     => $request->full_name,
                            'email'    => $request->email,
                            'password' => Hash::make(Str::random(24)), // Generate a random password
                            'type'     => 2, // guest customer
                        ]);
                        $isGuestOrder = true;
                        // event(new Registered($user));
                    }
                    // Auth::login($user);
                }
            }

            // Create the order with the authenticated user.
            $order = Order::create([
                'user_id'        => Auth::id(),
                'total'          => $request->total,
                'payment_method' => $request->payment_method,
                'shipping_method'=> $request->shipping_method,
                'status'         => 'pending',
                'guest_hash'     => Str::random(32), // Add guest hash for public URL
            ]);

            foreach ($request->items as $item) {
                OrderItem::create([
                    'order_id'           => $order->id,
                    'product_variant_id' => $item['variantId'],
                    'quantity'           => $item['quantity'],
                    'price'              => $item['price'],
                    'subtotal'           => $item['subtotal'],
                ]);
            }

            OrderDetail::create([
                'order_id'               => $order->id,
                'full_name'              => $request->full_name,
                'email'                  => $request->email,
                'address1'               => $request->address1,
                'address2'               => $request->address2,
                'zip'                    => $request->zip,
                'city'                   => $request->city,
                'state'                  => $request->state,
                'country'                => $request->country,
                'paypal_email'           => $request->payment_method === 'paypal' ? $request->paypal_email : null,
                'shipping_label_by_mail' => $request->shipping_label_by_mail ?? false,
                'payment_status' => 'Unpaid', // initial value
                'usps_label_option' => $request->usps_label_option ?? null,
                'fedex_label_option' => $request->fedex_label_option ?? null,
                'package_dimensions' => $request->package_dimensions ?? null,
                'package_weight' => $request->package_weight ?? null,
                'label_count' => $request->label_count ?? null,
                'manual_package' => $request->manual_package ?? false,
                'payment_details' => $request->payment_details ? json_encode($request->payment_details) : null,
                ]);

                if ($order) {

                    $shipStationService = new ShipStationService();
                    $shipStationOrder = $shipStationService->createOrder($order);
                    if (!isset($shipStationOrder['orderId'])) {
                        return response()->json(['error' => 'Failed to create order in ShipStation'], 500);
                    }

                    // Save ShipStation order ID
                    $order->update([
                        'shipstation_order_id' => $shipStationOrder['orderId'],
                        // 'status' => 'pending'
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
                        }

                        OrderCreated::dispatch($order);
                        if ($request->manual_package) {
                            OrderManualPackage::dispatch($order);
                        }
    
                    } catch (\Exception $e) {
                        Log::error('Label generation failed: '.$e->getMessage());
                    }

                    // $shipStationService->listWebhooks();
                    // we can create order in shipstation
                }

            session()->flash('success', 'Order created successfully.');

            // If an existing guest account was used, log them out and redirect to login.
            // if ($existingGuest) {
            //     Auth::logout();
            //     session()->flash('success', 'Order created successfully. Please log in to access your account.');
            //     return redirect()->route('login')->withInput(['email' => $request->email]);
            // }

            if ($isGuestOrder) {
                return Inertia::render('Checkout', [
                    'auth' => [
                        'user'   => null,
                        'order' => $order->load(['items', 'details']),
                    ],
                    'success' => true,
                    'message' => 'Order created successfully.',
                    'guest_url' => url("/guest/{$order->id}/{$order->guest_hash}"), // Add guest URL
                ]);
            }

            // For authenticated users, return the customer URL
            return Inertia::render('Checkout', [
                'auth' => [
                    'user'   => Auth::user()->load('customerDetails'),
                    'order' => $order->load(['items', 'details']),
                ],
                'success' => true,
                'message' => 'Order created successfully.',
                'customer_url' => url("/customer/{$order->id}"), // Add customer URL
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create order: ' . $e->getMessage()
            ], 500);
        }
    }
}
