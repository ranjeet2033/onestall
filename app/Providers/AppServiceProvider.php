<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Bind OTP Service Interface with default Log Driver
        $this->app->singleton(\App\Services\Otp\OtpServiceInterface::class, function () {
            return new \App\Services\Otp\LogOtpDriver();
        });

        // Bind Penny-drop Bank Verification Service Interface with default Stub Driver
        $this->app->singleton(\App\Services\Banking\BankVerificationServiceInterface::class, function () {
            return new \App\Services\Banking\StubBankVerificationService();
        });

        // Bind Search Service Interface with Database / MySQL Fulltext & Trigram Fallback Driver
        $this->app->singleton(\App\Services\Search\SearchServiceInterface::class, function () {
            return new \App\Services\Search\DatabaseSearchService();
        });

        // Bind Logistics Providers and Manager (OneStall Cargo + Shiprocket Aggregator)
        $this->app->singleton(\App\Services\Cargo\ShiprocketClient::class);
        $this->app->singleton(\App\Services\Cargo\ShiprocketLogisticsProvider::class);
        $this->app->singleton(\App\Services\Cargo\OneStallCargoProvider::class);
        $this->app->singleton(\App\Services\Cargo\LogisticsManager::class);

        $this->app->singleton(\App\Services\Cargo\Contracts\LogisticsProvider::class, function ($app) {
            return $app->make(\App\Services\Cargo\LogisticsManager::class);
        });

        // Bind Notification Gateways (Pluggable SMS, WhatsApp, Push)
        $this->app->singleton(\App\Services\Notification\Drivers\SmsGatewayInterface::class, function () {
            return new \App\Services\Notification\Drivers\MockSmsDriver();
        });

        $this->app->singleton(\App\Services\Notification\Drivers\WhatsAppGatewayInterface::class, function () {
            return new \App\Services\Notification\Drivers\MockWhatsAppDriver();
        });

        $this->app->singleton(\App\Services\Notification\Drivers\PushGatewayInterface::class, function () {
            return new \App\Services\Notification\Drivers\MockPushDriver();
        });

        // Bind OneStall Marketplace AI Engine Services
        $this->app->singleton(\App\Services\AI\AiManager::class);

        $this->app->singleton(
            \App\Services\AI\Contracts\SemanticSearchParserInterface::class,
            \App\Services\AI\SemanticSearch\NaturalLanguageSearchParser::class
        );

        $this->app->singleton(
            \App\Services\AI\Contracts\RecommendationServiceInterface::class,
            \App\Services\AI\Recommendations\MarketplaceRecommendationService::class
        );

        $this->app->singleton(
            \App\Services\AI\Contracts\SellerAiAssistantInterface::class,
            \App\Services\AI\SellerAssistant\SellerAiAssistantService::class
        );

        $this->app->singleton(
            \App\Services\AI\Contracts\DemandForecastingInterface::class,
            \App\Services\AI\Forecasting\DemandForecastingService::class
        );

        $this->app->singleton(
            \App\Services\AI\Contracts\OrderFraudScorerInterface::class,
            \App\Services\AI\Fraud\OrderFraudScorerService::class
        );

        $this->app->singleton(
            \App\Services\AI\Contracts\SupportAiReplyInterface::class,
            \App\Services\AI\Support\SupportAiReplyService::class
        );

        // Graceful Redis fallback: check Redis reachability if queue, session or cache is set to redis/failover
        if (config('session.driver') === 'redis' || config('queue.default') === 'redis' || config('cache.default') === 'redis' || config('cache.default') === 'failover') {
            try {
                $redisHost = config('database.redis.default.host', '127.0.0.1');
                $redisPort = (int) config('database.redis.default.port', 6379);
                $socket = @fsockopen($redisHost, $redisPort, $errno, $errstr, 0.1);
                if (!$socket) {
                    if (config('session.driver') === 'redis') {
                        config(['session.driver' => 'database']);
                    }
                    if (config('queue.default') === 'redis') {
                        config(['queue.default' => 'database']);
                    }
                    if (config('cache.default') === 'redis' || config('cache.default') === 'failover') {
                        config(['cache.default' => 'database']);
                    }
                } else {
                    fclose($socket);
                }
            } catch (\Throwable) {
                if (config('session.driver') === 'redis') {
                    config(['session.driver' => 'database']);
                }
                if (config('queue.default') === 'redis') {
                    config(['queue.default' => 'database']);
                }
                if (config('cache.default') === 'redis' || config('cache.default') === 'failover') {
                    config(['cache.default' => 'database']);
                }
            }
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Performance: Enforce strict eager loading in development & testing, with graceful logging
        Model::preventLazyLoading(! $this->app->isProduction());
        Model::handleLazyLoadingViolationUsing(function ($model, $relation) {
            \Illuminate\Support\Facades\Log::warning(sprintf(
                'N+1 Lazy Loading detected on [%s] for relation [%s]. Eager load this relation to optimize performance.',
                get_class($model),
                $relation
            ));
        });

        // View Composer: Share dynamic categories across storefront layout (memoized per-request)
        \Illuminate\Support\Facades\View::composer('layouts.storefront', function ($view) {
            static $navCategories = null;
            if ($navCategories === null) {
                $navCategories = app(\App\Services\Storefront\StorefrontService::class)->getCategories();
            }
            $view->with('navCategories', $navCategories);
        });

        // Horizon authorization gate (when enabled via config)
        if ((config('onestall.enable_horizon') ?? config('onestall.enable_horizon', false)) && class_exists(\Laravel\Horizon\Horizon::class)) {
            Gate::define('viewHorizon', function ($user = null) {
                return (bool) optional($user)->hasRole('super-admin');
            });
        }

        // Notification Delivery & Failure Telemetry Listener
        Event::listen(\Illuminate\Notifications\Events\NotificationSent::class, function ($event) {
            if ($event->channel === 'mail' && is_object($event->notifiable)) {
                \App\Models\NotificationLog::create([
                    'notifiable_type' => get_class($event->notifiable),
                    'notifiable_id' => $event->notifiable->id ?? null,
                    'event_key' => property_exists($event->notification, 'eventKey') ? $event->notification->eventKey : 'mail_notification',
                    'channel' => 'mail',
                    'recipient' => $event->notifiable->email ?? (string) ($event->notifiable->id ?? ''),
                    'content' => property_exists($event->notification, 'eventKey') ? "Sent mail for {$event->notification->eventKey}" : 'Sent mail notification',
                    'status' => 'sent',
                    'sent_at' => now(),
                ]);
            }
        });

        Event::listen(\Illuminate\Notifications\Events\NotificationFailed::class, function ($event) {
            if (is_object($event->notifiable)) {
                $errorMsg = isset($event->data['exception']) && $event->data['exception'] instanceof \Throwable
                    ? $event->data['exception']->getMessage()
                    : 'Channel delivery failure';

                \App\Models\NotificationLog::create([
                    'notifiable_type' => get_class($event->notifiable),
                    'notifiable_id' => $event->notifiable->id ?? null,
                    'event_key' => property_exists($event->notification, 'eventKey') ? $event->notification->eventKey : 'notification_failed',
                    'channel' => is_string($event->channel) ? $event->channel : 'channel',
                    'recipient' => $event->notifiable->email ?? $event->notifiable->phone ?? (string) ($event->notifiable->id ?? ''),
                    'content' => 'Notification dispatch failed',
                    'status' => 'failed',
                    'error_message' => $errorMsg,
                ]);
            }
        });
    }
}
