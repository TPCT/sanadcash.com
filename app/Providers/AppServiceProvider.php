<?php

namespace App\Providers;

use App\Models\FileExtension;
use App\Settings\General;
use App\Settings\Site;
use BezhanSalleh\FilamentShield\Facades\FilamentShield;
use Carbon\Carbon;
use Filament\Support\Assets\Css;
use Filament\Support\Assets\Js;
use Filament\Support\Facades\FilamentAsset;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Livewire\Livewire;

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

        FilamentShield::configurePermissionIdentifierUsing(function ($resource){
            return Str::of($resource)
                   ->afterLast('\\')
                    ->before('Resource')
                    ->snake()
                    ->replace('_', '-')
                    ->toString();
        });

        \Config::set('app.timezone', app(General::class)->site_timezone);
        \Config::set('captcha.secret', app(Site::class)->captcha_secret_key);
        \Config::set('captcha.sitekey', app(Site::class)->captcha_site_key);
        \Config::set('app.name', app(General::class)->site_title[config('app.locale')]);
        \Config::set('curator.accepted_file_types', FileExtension::all()->pluck('extension')->toArray());

        if (app(General::class)->default_locale)
            \Config::set('app.locale', app(General::class)->default_locale);

        if (app(General::class)->locales){
            \Config::set('app.locales', \Arr::mapWithKeys(app(General::class)->locales, function ($value){
                return [$value['locale'] => $value['language']];
            }));

            \Config::set('app.locales_images', \Arr::mapWithKeys(app(General::class)->locales, function ($value){
                return [$value['locale'] => asset('/storage/' . $value['image'])];
            }));
        }


    }
}

