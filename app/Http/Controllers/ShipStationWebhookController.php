<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use App\Events\OrderDelivered;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class ShipStationWebhookController extends Controller
{
    /**
     * Handle ShipStation webhook requests.
     */
    public function handle(Request $request)
    {
        Log::info("ShipStation webhook handle() start");

        // 1. Verify HMAC Signature (optional, uncomment if needed)
        // $this->verifyHmacSignature($request);

        $payload = $request->json()->all();
        Log::info('Webhook Payload:', $payload);

        // 2. Determine Resource Type and URL
        $resourceType = $payload['resource_type'] ?? null;
        $resourceUrl = $payload['resource_url'] ?? null;

        if (!$resourceType || !$resourceUrl) {
            Log::error('Invalid payload structure', $payload);
            return response()->json(['error' => 'Invalid payload'], 400);
        }

        // 3. Fetch Resource Details from ShipStation using the resource_url
        $resourceDetails = $this->fetchResourceDetails($resourceUrl);

        // 4. Extract Order ID Based on Resource Type
        $orderId = match($resourceType) {
            'FULFILLMENT_SHIPPED' => $resourceDetails['fulfillments'][0]['orderId'] ?? null,
            'SHIP_NOTIFY' => $resourceDetails['shipments'][0]['orderId'] ?? null,
            'ITEM_SHIP_NOTIFY' => $resourceDetails['shipments'][0]['orderId'] ?? null,
            'ORDER_NOTIFY' => $this->handleOrderNotify($resourceDetails),
            default => null
        };

        if (!$orderId) {
            Log::error('Order ID extraction failed', $resourceDetails);
            return response()->json(['error' => 'Order ID not found'], 400);
        }

        // 5. Update Order Status
        $order = Order::where('shipstation_order_id', $orderId)->first();
        if (!$order) {
            Log::error("Order not found: {$orderId}");
            return response()->json(['error' => 'Order not found'], 404);
        }

        $newStatus = $this->determineOrderStatus($resourceType, $resourceDetails);
        $order->update(['status' => $newStatus]);
        if ($newStatus === 'completed') {
            event(new OrderDelivered($order));
        }
        Log::info("Order {$order->id} updated to {$newStatus}");
        return response()->json(['message' => 'Status updated']);
    }

    private function handleOrderNotify(array $orderData)
    {
        // Handle batch order notifications
        if (isset($orderData['orders']) && count($orderData['orders']) > 0) {
            return $orderData['orders'][0]['orderId'];
        }
        return $orderData['orderId'] ?? null;
    }

    private function determineOrderStatus(string $resourceType, array $details): string
    {
        return match($resourceType) {
            'FULFILLMENT_SHIPPED' => 'completed',
            'SHIP_NOTIFY' => 'shipped',
            'ORDER_NOTIFY' => $this->mapOrderStatus(
                $details['orders'][0]['orderStatus'] ?? 'unknown'
            ),
            default => 'pending'
        };
    }

    private function mapOrderStatus(string $shipstationStatus): string
    {
        return match($shipstationStatus) {
            'awaiting_payment' => 'pending',
            'awaiting_shipment' => 'pending',
            'shipped' => 'shipped',
            'cancelled' => 'cancelled',
            default => 'pending'
        };
    }

    /**
     * Fetch resource details from ShipStation API based on the provided resource URL.
     */
    private function fetchResourceDetails(string $resourceUrl): array
    {
        $apiKey    = config('services.shipstation.api_key');
        $apiSecret = config('services.shipstation.api_secret');

        try {
            $response = Http::withBasicAuth($apiKey, $apiSecret)->get($resourceUrl);
            if ($response->ok()) {
                return $response->json();
            } else {
                Log::error('Failed to fetch resource details', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
                return [];
            }
        } catch (\Exception $e) {
            Log::error('Exception while fetching resource details: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Verify the HMAC signature sent with the webhook request.
     * ShipStation sends an "X-ShipStation-HMAC-SHA256" header that you can compare.
     */
    private function verifyHmacSignature(Request $request): void
    {
        $apiSecret   = config('services.shipstation.api_secret');
        $payloadBody = $request->getContent();
        $computedSig = base64_encode(hash_hmac('sha256', $payloadBody, $apiSecret, true));
        $receivedSig = $request->header('X-ShipStation-HMAC-SHA256');

        if ($computedSig !== $receivedSig) {
            Log::error('Invalid HMAC signature', [
                'computed' => $computedSig,
                'received' => $receivedSig
            ]);
            abort(401, 'Invalid signature');
        }
    }
}
