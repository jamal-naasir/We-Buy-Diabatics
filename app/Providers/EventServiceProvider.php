<?php

namespace App\Providers;

use App\Events\OrderCreated;
use App\Events\OrderApproved;
use App\Events\OrderDelivered;
use App\Events\OrderManualPackage;
use Illuminate\Support\ServiceProvider;
use App\Listeners\SendOrderCreatedNotification;
use App\Listeners\SendOrderApprovedNotification;
use App\Listeners\SendOrderDeliveredNotification;
use App\Listeners\SendOrderManualPackageNotification;

class EventServiceProvider extends ServiceProvider
{
        /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        OrderCreated::class => [
            SendOrderCreatedNotification::class,
        ],
        OrderApproved::class => [
            SendOrderApprovedNotification::class,
        ],
        OrderDelivered::class => [
            SendOrderDeliveredNotification::class,
        ],
        OrderManualPackage::class => [
            SendOrderManualPackageNotification::class,
        ],
    ];
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }

}
