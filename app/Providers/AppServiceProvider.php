<?php

namespace App\Providers;

use App\Helpers\FormatHelper;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\Shipper;
use App\Models\User;
use App\Policies\CustomerPolicy;
use App\Policies\OrderPolicy;
use App\Policies\ProductPolicy;
use App\Policies\ShipperPolicy;
use App\Policies\UserPolicy;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->registerPolicies();
        $this->registerGates();
        $this->registerBladeDirectives();
    }

    /**
     * Register model policies
     */
    protected function registerPolicies(): void
    {
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Shipper::class, ShipperPolicy::class);
        Gate::policy(Customer::class, CustomerPolicy::class);
        Gate::policy(Product::class, ProductPolicy::class);
        Gate::policy(Order::class, OrderPolicy::class);
    }

    /**
     * Register authorization gates
     */
    protected function registerGates(): void
    {
        // Super admin bypass all gates
        Gate::before(function (User $user, string $ability) {
            if ($user->hasRole('super-admin')) {
                return true;
            }

            return null;
        });

        // Define custom gates
        Gate::define('access-admin', function (User $user) {
            return $user->hasAnyRole(['super-admin', 'admin', 'manager']);
        });

        Gate::define('manage-tenants', function (User $user) {
            return $user->hasRole('super-admin');
        });

        Gate::define('view-reports', function (User $user) {
            return $user->hasPermissionTo('reports.view');
        });

        Gate::define('view-audit-logs', function (User $user) {
            return $user->hasPermissionTo('audit_logs.view');
        });
    }

    /**
     * Register custom Blade directives for formatting
     */
    protected function registerBladeDirectives(): void
    {
        // Date formatting: @date($date)
        Blade::directive('date', function ($expression) {
            return "<?php echo \App\Helpers\FormatHelper::formatDate($expression); ?>";
        });

        // DateTime formatting: @datetime($date)
        Blade::directive('datetime', function ($expression) {
            return "<?php echo \App\Helpers\FormatHelper::formatDateTime($expression); ?>";
        });

        // Full DateTime formatting: @datetimefull($date)
        Blade::directive('datetimefull', function ($expression) {
            return "<?php echo \App\Helpers\FormatHelper::formatDateTimeFull($expression); ?>";
        });

        // Relative time: @relative($date)
        Blade::directive('relative', function ($expression) {
            return "<?php echo \App\Helpers\FormatHelper::formatRelative($expression); ?>";
        });

        // Currency formatting: @currency($amount)
        Blade::directive('currency', function ($expression) {
            return "<?php echo \App\Helpers\FormatHelper::formatCurrency($expression); ?>";
        });

        // Phone formatting: @phone($phone)
        Blade::directive('phone', function ($expression) {
            return "<?php echo \App\Helpers\FormatHelper::formatPhone($expression); ?>";
        });

        // Number formatting: @number($value)
        Blade::directive('number', function ($expression) {
            return "<?php echo \App\Helpers\FormatHelper::formatNumber($expression); ?>";
        });

        // Percentage formatting: @percent($value)
        Blade::directive('percent', function ($expression) {
            return "<?php echo \App\Helpers\FormatHelper::formatPercent($expression); ?>";
        });

        // File size formatting: @filesize($bytes)
        Blade::directive('filesize', function ($expression) {
            return "<?php echo \App\Helpers\FormatHelper::formatFileSize($expression); ?>";
        });

        // Order status: @orderstatus($status)
        Blade::directive('orderstatus', function ($expression) {
            return "<?php echo \App\Helpers\FormatHelper::formatOrderStatus($expression); ?>";
        });

        // Shipper status: @shipperstatus($status)
        Blade::directive('shipperstatus', function ($expression) {
            return "<?php echo \App\Helpers\FormatHelper::formatShipperStatus($expression); ?>";
        });

        // User role: @role($role)
        Blade::directive('formatrole', function ($expression) {
            return "<?php echo \App\Helpers\FormatHelper::formatRole($expression); ?>";
        });

        // Truncate text: @truncate($text, $length)
        Blade::directive('truncate', function ($expression) {
            return "<?php echo \App\Helpers\FormatHelper::truncate($expression); ?>";
        });
    }
}
