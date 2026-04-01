<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Spatie\Menu\Laravel\Menu;

class NavigationServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Menu::macro('primary', fn () => Menu::new()
            ->url('/', 'Home')
            ->url('originals', 'Originals')
            ->url('topics', 'Topics')
            ->url('archive', 'Archive')
            ->url('newsletter', 'Newsletter')
            // ->url('speaking', 'Speaking')
            ->url('about', 'About')
            ->setActiveFromRequest());

        Menu::macro('secondary', function () {
            return Menu::new()
                ->url('search', 'Search')
                ->url('community', 'Community')
                ->url('music', 'Music')
                ->url('uses', 'Uses')
                ->url('advertising', 'Advertising')
                ->url('legal', 'Legal')
                ->setActiveFromRequest();
        });
    }
}
