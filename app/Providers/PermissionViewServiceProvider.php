<?php

namespace App\Providers;

use App\Services\Interfaces\RBACServiceInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class PermissionViewServiceProvider extends ServiceProvider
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
     *
     * Shares $userPermissions with all views and registers Blade directives
     * for conditionally rendering UI elements based on permissions.
     */
    public function boot(): void
    {
        // Share user permissions with all views via a view composer
        View::composer('*', function ($view) {
            $user = Auth::user();

            if ($user) {
                /** @var RBACServiceInterface $rbacService */
                $rbacService = app(RBACServiceInterface::class);
                $userPermissions = $rbacService->getUserPermissions($user);
                $view->with('userPermissions', $userPermissions);
            } else {
                $view->with('userPermissions', []);
            }
        });

        // @canAction('upload', 'YTKC') ... @endCanAction
        Blade::directive('canAction', function (string $expression) {
            return "<?php if(app(\App\Services\Interfaces\RBACServiceInterface::class)->checkPermission(auth()->user(), {$expression})): ?>";
        });

        Blade::directive('endCanAction', function () {
            return '<?php endif; ?>';
        });
    }
}
