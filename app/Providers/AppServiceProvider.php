<?php

namespace App\Providers;

use App\View\Composers\NotificationComposer;
use App\Models\LoginAudit;
use App\Models\Soft_copy_requests;
use App\Models\TrademarkRequest;
use App\Observers\RequestLogObserver;
use App\Models\Photo_vid_request_informations;
use App\Models\Publishing_request_informaitons;
use App\Models\Socmed_request_information;
use App\Policies\RequestTaskPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\View;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // The notification bell gets its data here instead of in every controller.
        View::composer('admin.assets.notif', NotificationComposer::class);

        // Who may change a specific request (see RequestTaskPolicy)
        foreach ([Publishing_request_informaitons::class, Socmed_request_information::class, Photo_vid_request_informations::class] as $model) {
            Gate::policy($model, RequestTaskPolicy::class);
        }

        // Every submit / status change / assignment on a request writes a request_logs row
        foreach ([
            Publishing_request_informaitons::class, Socmed_request_information::class, Photo_vid_request_informations::class,
            Soft_copy_requests::class, TrademarkRequest::class,
        ] as $model) {
            $model::observe(RequestLogObserver::class);
        }

        // One password rule for the whole app (use Password::defaults() in validation).
        Password::defaults(fn () => Password::min(8)->mixedCase()->numbers()->symbols());

        // Record in the audit log when someone confirms their email.
        Event::listen(Verified::class, fn (Verified $event) => LoginAudit::record('email_verified', $event->user, $event->user->email));
    }
}
