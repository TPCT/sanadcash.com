<?php

namespace App\Helpers;


trait HasSlug
{
    public function getRouteKey(){
        return $this->slug;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected static function bootHasSlug(){
        static::creating(function ($model){
            if ($model->slug)
                return;
            $model->slug = \Str::slug($model->translate('title', config('app.locale')));
        });
    }
}
