<?php

namespace App\Helpers;

use App\Models\TranslationCategory;
use App\Settings\General;
use Illuminate\Support\Facades\Cache;
use Illuminate\Translation\FileLoader;

class TranslationLoader extends FileLoader
{

    public function load($locale, $group, $namespace = null)
    {
        $route_locale = request()->segment(1);
        $route_locale = \Arr::where(app(General::class)->locales, function($value, $key) use ($route_locale) {
            return $value['locale'] == $route_locale;
        });
        $route_locale = $route_locale ? request()->segment(1) : app()->getLocale();
        $file_loader = new FileLoader($this->files, $this->paths);
        if (!is_null($namespace) && $namespace !== "*") {
            $namespace_translations = $this->loadNamespaced($route_locale, $group, $namespace);
            if (empty($namespace_translations))
                $namespace_translations = $this->loadNamespaced($locale, $group, $namespace);
            $category_translations = TranslationCategory::getTranslations($route_locale, $namespace . "::" . $group);
            return array_merge($namespace_translations, $category_translations);
        }
        return Cache::remember(
            "locale.fragments.{$route_locale}.{$group}",
            0,
            function() use ($group, $route_locale, $file_loader, $namespace) {
                return array_merge(
                    $file_loader->load($route_locale, $group),
                    TranslationCategory::getTranslations($route_locale, $group)
                );
            });
    }
}
