<?php
namespace App\Providers;

use App\Events\AppointmentCreated;
use App\Events\AppointmentUpdated;
use App\Events\AppointmentCanceled;
use App\Listeners\SendAppointmentNotification;
use App\Listeners\SendAppointmentUpdatedNotification;
use App\Listeners\SendAppointmentCanceledNotification;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
        AppointmentCreated::class => [
            SendAppointmentNotification::class,
        ],
        AppointmentUpdated::class => [
            SendAppointmentUpdatedNotification::class,
        ],
        AppointmentCanceled::class => [
            SendAppointmentCanceledNotification::class,
        ],
    ];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot();
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     *
     * @return bool
     */
    public function shouldDiscoverEvents()
    {
        return false;
    }
}
