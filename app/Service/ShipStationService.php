<?php

namespace App\Service;

use GuzzleHttp\Client;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Exception\RequestException;

class ShipStationService
{
    protected $client;
    protected $apiKey;
    protected $apiSecret;

    public function __construct()
    {
        $this->apiKey = "4fecb47b06ff43298202f6bce76bb4ae";
        $this->apiSecret = "3405c8c22e374d31858a33ecd8e45bcb";
        $this->client = new Client([
            'base_uri' => 'https://ssapi.shipstation.com',
            'auth' => [$this->apiKey, $this->apiSecret],
            'headers' => [
                'Authorization' => 'Basic ' . base64_encode("{$this->apiKey}:{$this->apiSecret}"),
                'Content-Type' => 'application/json',
            ],
            // 'verify' => false, // Remove this in production

        ]);
    }

    public function listWebhooks()
    {
        try {
            $response = $this->client->get('webhooks', [
                'verify' => false,
            ]);
            dd(json_decode($response->getBody(), true));
            return json_decode($response->getBody(), true);
        } catch (GuzzleException $e) {
            throw new \Exception('Failed to list ShipStation orders: ' . $e->getMessage());
        }
    }
        /**
     * Create an order in ShipStation
     */
    public function createOrder($order)
    {
        try {
            // Static company address (destination)
            $companyAddress = [
                'name' => 'We Buy Diabetic Supplies',
                'street1' => '8 Morningside CT',
                'city' => 'Flemington',
                'state' => 'NJ',
                'postalCode' => '08822',
                'country' => 'US',
                'residential' => false // Assuming this is a commercial address
            ];

            $auth = base64_encode($this->apiKey . ':' . $this->apiSecret);
            $response = $this->client->post('orders/createorder', [
                'json' => [
                    'orderNumber'    => 'ORDER-' . $order->id,
                    'orderDate'      => now()->toDateTimeString(),
                    'orderStatus'    => 'awaiting_shipment',
                    'customerEmail'  => $order->details->email,

                    // Bill to = Customer's address (payer)
                    'billTo' => [
                        'name' => $order->details->full_name,
                        'street1' => $order->details->address1,
                        'city' => $order->details->city,
                        'state' => $order->details->state,
                        'postalCode' => $order->details->zip,
                        'country' => $order->details->country,
                    ],

                    // Ship to = Static company address (receiver)
                    'shipTo' => $companyAddress,

                    // Shipping details
                    'amountPaid' => $order->total,
                    'shippingAmount' => 0,
                    'items' => $order->items->map(function ($item) {
                        return [
                            'sku' => 'SKU-' . $item->product_variant_id,
                            'name' => $item->product_variant->type ?? 'Unknown Item',
                            'quantity' => $item->quantity,
                            'unitPrice' => $item->price,
                        ];
                    })->toArray(),

                    // Important for return labels
                    'advancedOptions' => [
                        'billToParty' => 'recipient', // Who pays for shipping
                        'containsAlcohol' => false,
                        'mergedOrSplit' => false,
                        'nonMachinable' => false,
                    ]
                ],
                'verify' => false,
            ]);

            $shipStationOrder = json_decode($response->getBody(), true);
            return $shipStationOrder;

        } catch (GuzzleException $e) {
            throw new \Exception('Failed to create ShipStation order: ' . $e->getMessage());
        }
    }


    public function updateOrder($order)
    {
        try {

            $auth = base64_encode($this->apiKey . ':' . $this->apiSecret);
            //first we need to get orders from api of shipstation.com

            $response = $this->client->post('orders/createorder', [
                'json' => [
                    'orderNumber'    => 'ORDER-' . $order->id,
                    'orderKey'      => $order->shipstation_order_id,
                    'orderDate'      => now()->toDateTimeString(),
                    'orderStatus'    => 'awaiting_shipment',
                    'customerEmail'  => $order->details->email,
                    // Use the client's provided billing address
                    'billTo'         => [
                        // 'name'       => 'John Doe', // Adjust as needed
                        // 'street1'    => '42 Old Chester Road',
                        // 'city'       => 'Gladstone',
                        // 'state'      => 'NJ',
                        // 'postalCode' => '07934',
                        // 'country'    => 'US',
                        'name' => $order->details->full_name,
                        'street1' => $order->details->address1,
                        'city' => $order->details->city,
                        'state' => $order->details->state,
                        'postalCode' => $order->details->zip,
                        'country' => $order->details->country,

                    ],
                    // Use the client's provided shipping address
                    'shipTo'         => [
                        // 'name'         => 'John Doe', // Adjust as needed
                        // 'company'      => 'Your Company Name',
                        // 'street1'      => '432 Azalea Terrace',
                        // 'city'         => 'Branchburg',
                        // 'state'        => 'NJ',
                        // 'postalCode'   => '08876',
                        // 'country'      => 'US',
                        // 'phone'        => '1234567890',
                        'residential'  => true,
                        'name' => $order->details->full_name,
                        'street1' => $order->details->address1,
                        'city' => $order->details->city,
                        'state' => $order->details->state,
                        'postalCode' => $order->details->zip,
                        'country' => $order->details->country,

                    ],
                    'amountPaid' => $order->total,
                    'shippingAmount' => 0,
                    'items' => $order->items->map(function ($item) {
                        return [
                            'sku' => 'SKU-' . $item->product_variant_id,
                            'name' => $item->product_variant->type ?? 'Unknown Item',
                            'quantity' => $item->quantity,
                            'unitPrice' => $item->price,
                        ];
                    })->toArray(),
                ],
                // 'verify' => false,
            ]);

            $shipStationOrder = json_decode($response->getBody(), true);

            return $shipStationOrder;
        } catch (GuzzleException $e) {
            throw new \Exception('Failed to create ShipStation order: ' . $e->getMessage());
        }
    }
    /**
     * Create a shipping label.
     */
    public function createLabel($order, $carrierCode, $serviceCode, $packageCode)
    {
        try {
            $packageInfo = $order->details;

            // Static company address (destination)
            $companyAddress = [
                'name' => 'We Buy Diabetic Supplies',
                'street1' => '8 Morningside CT',
                'city' => 'Flemington',
                'state' => 'NJ',
                'postalCode' => '08822',
                'country' => 'US',
                'residential' => false
            ];

            // Customer address (shipFrom)
            $customerAddress = [
                'name' => $order->details->full_name,
                'street1' => $order->details->address1,
                'city' => $order->details->city,
                'state' => $order->details->state,
                'postalCode' => $order->details->zip,
                'country' => $order->details->country,
                'residential' => true
            ];

            // Get weight and dimensions
            $weightValue = $packageInfo->package_weight ?? 1;
            $dimensions = $this->parseDimensions($packageInfo->package_dimensions);

            $payload = [
                'carrierCode' => $carrierCode,
                'serviceCode' => $serviceCode,
                'packageCode' => $packageCode,
                'confirmation' => 'delivery',
                'shipDate' => now()->format('Y-m-d'),
                'weight' => [
                    'value' => $weightValue,
                    'units' => 'pounds'
                ],
                'dimensions' => [
                    'units' => 'inches',
                    'length' => $dimensions['length'] ?? 1,
                    'width' => $dimensions['width'] ?? 1,
                    'height' => $dimensions['height'] ?? 1
                ],
                'shipFrom' => $customerAddress,
                'shipTo' => $companyAddress,
                'advancedOptions' => [
                    'customField1' => 'Order #' . $order->id,
                    // 'billToParty' => 'recipient' // Company pays for shipping
                ],
                'testLabel' => false
            ];

            $response = $this->client->post('/shipments/createlabel', [
                'headers' => [
                    'Authorization' => 'Basic ' . base64_encode($this->apiKey . ':' . $this->apiSecret),
                    'Content-Type' => 'application/json'
                ],
                'json' => $payload,
                'verify' => false
            ]);
            // dd(json_decode($response->getBody(), true));
            return json_decode($response->getBody(), true);

        } catch (RequestException $e) {
            $errorResponse = $e->hasResponse() ? $e->getResponse()->getBody()->getContents() : 'No response';
            Log::error('Label creation failed: ' . $e->getMessage() . ' | Response: ' . $errorResponse);
            throw new \Exception('Label creation failed: ' . $errorResponse);
        }
    }

    private function parseDimensions($dimensions)
    {
        if (is_string($dimensions)) {
            // Handle JSON format
            if ($parsed = json_decode($dimensions, true)) {
                return $parsed;
            }

            // Handle "LxWxH" format
            if (str_contains($dimensions, 'x')) {
                $dims = explode('x', $dimensions);
                return [
                    'length' => (float)($dims[0] ?? 1),
                    'width' => (float)($dims[1] ?? 1),
                    'height' => (float)($dims[2] ?? 1)
                ];
            }
        }

        return ['length' => 1, 'width' => 1, 'height' => 1];
    }

    /**
     * Track a shipment.
     */
    // public function trackShipment($trackingNumber)
    // {
    //     try {
    //         $response = $this->client->get('/shipments/track', [
    //             'query' => [
    //                 'trackingNumber' => $trackingNumber,
    //             ],
    //             // 'verify' => false,
    //         ]);

    //         return json_decode($response->getBody(), true);
    //     } catch (GuzzleException $e) {
    //         throw new \Exception('Failed to track shipment: ' . $e->getMessage());
    //     }
    // }

    /**
     * Get a list of carriers.
     */
    // public function getCarriers()
    // {
    //     try {
    //         $response = $this->client->get('/carriers');

    //         return json_decode($response->getBody(), true);
    //     } catch (GuzzleException $e) {
    //         throw new \Exception('Failed to get carriers: ' . $e->getMessage());
    //     }
    // }
    /**
     * Mark an order as shipped.
     */
    // public function markAsShipped($orderId, $carrierCode, $trackingNumber)
    // {
    //     try {
    //         $response = $this->client->post('/orders/markasshipped', [
    //             'json' => [
    //                 'orderId'        => $orderId,
    //                 'carrierCode'    => $carrierCode,
    //                 'trackingNumber' => $trackingNumber,
    //             ],
    //             // 'verify' => false,
    //         ]);

    //         return json_decode($response->getBody(), true);
    //     } catch (GuzzleException $e) {
    //         throw new \Exception('Failed to mark order as shipped: ' . $e->getMessage());
    //     }
    // }

//     public function registerWebhook($webhookUrl)
// {
//     try {
//         $response = $this->client->post('/webhooks', [
//             'json' => [
//                 'target_url' => $webhookUrl,
//                 'event' => 'ORDER_NOTIFY_SHIP',
//                 'friendly_name' => 'Order Shipping Notification',
//             ]
//         ]);

//         return json_decode($response->getBody(), true);
//     } catch (GuzzleException $e) {
//         Log::error('Webhook registration failed: '.$e->getMessage());
//         return null;
// }
// }
// public function subscribeToWebhooks()
// {
//     $webhookUrl = 'https://hiaman/api/webhook/shipstation';
//     try {
//         $response = $this->client->post('webhooks/subscribe', [
//             'json' => [
//                 'target_url' => $webhookUrl,
//                 'event' => 'ORDER_NOTIFY',
//                 'friendly_name' => 'Order Status Updates',
//                 'store_id' => null // For all stores
//             ],
//             'verify' => false,

//         ]);
//         // dd(json_decode($response->getBody(), true));

//         return json_decode($response->getBody(), true);
//     } catch (GuzzleException $e) {
//         throw new \Exception('Failed to subscribe to webhooks: ' . $e->getMessage());
//     }
// }


}
