<?php

namespace Modules\Core\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class ModuleServiceProvider extends ServiceProvider
{
    /**
     * @return array<int, string>
     */
    protected function modules(): array
    {
        return config('erp.modules', []);
    }

    public function register(): void
    {
        foreach ($this->modules() as $module) {
            $provider = "Modules\\{$module}\\Providers\\{$module}ServiceProvider";

            if (class_exists($provider)) {
                $this->app->register($provider);
            }
        }
    }

    public function boot(): void
    {
        foreach ($this->modules() as $module) {
            $this->loadModuleRoutes($module);
            $this->loadModuleViews($module);
        }
    }

    protected function loadModuleRoutes(string $module): void
    {
        $webRoutes = base_path("Modules/{$module}/Routes/web.php");

        if (file_exists($webRoutes)) {
            Route::middleware('web')->group($webRoutes);
        }
    }

    protected function loadModuleViews(string $module): void
    {
        $path = base_path("Modules/{$module}/Presentation/Pages");

        if (is_dir($path)) {
            $this->loadViewsFrom($path, strtolower($module));
        }
    }
}
