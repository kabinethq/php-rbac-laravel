<?php

namespace Kabinet\Rbac\Laravel;

use Illuminate\Support\ServiceProvider;
use Kabinet\Kabinet;
use Kabinet\Rbac\Catalog;
use Kabinet\Rbac\Rbac;
use Kabinet\Rbac\Store;

/**
 * `kabinet/rbac` on Laravel (auto-discovered, next to `kabinet/laravel`'s provider): roles in this app's database
 * and their resource, `kabinet:user`, and with `kabinet.users` = `kabinet` the panel's own users (`Admin`) and theirs.
 */
final class RbacServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(Store::class, RbacStore::class);

        // `kabinet/laravel`'s guard signs in the `kabinet` user provider when there is one (it looks at boot).
        if ($this->app['config']->get('kabinet.users') === 'kabinet') {
            $this->app['config']->set('auth.providers.kabinet', ['driver' => 'eloquent', 'model' => Admin::class]);
        }
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
        $this->loadJsonTranslationsFrom(Rbac::TRANSLATIONS);

        $this->callAfterResolving(Kabinet::class, function (Kabinet $kabinet) {
            // The app enabled RBAC while building the panel, if at all.
            $rbac = Rbac::of($kabinet);
            if ($rbac === null) {
                return;
            }
            $rbac->extend(fn (Catalog $catalog) => event(new BuildingPermissions($catalog)));
            $this->registerResources($kabinet);
        });

        if ($this->app->runningInConsole()) {
            $this->commands([UserCommand::class]);
        }
    }

    /**
     * Roles, and with the panel's own users the admins, under Access in the menu. An app that registered a resource
     * of that name (its own roles screen) keeps it. RBAC reads the registered resources when asked, not at
     * `enable()`, so these count as any other.
     */
    private function registerResources(Kabinet $kabinet): void
    {
        $resources = [RoleResource::class];
        if ($this->app['config']->get('kabinet.users') === 'kabinet') {
            $resources[] = AdminResource::class;
        }
        foreach ($resources as $resource) {
            if ($kabinet->registeredResource($resource::NAME) === null) {
                $kabinet->resource($resource);
            }
        }
    }
}
