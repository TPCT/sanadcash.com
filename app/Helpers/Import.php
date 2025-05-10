<?php

namespace App\Helpers;

trait Import
{
    private function transform($header): array
    {
        $modified_header = [];
        foreach ($header as $header_key) {
            $header_key = \Arr::get($this->transforms, $header_key, $header_key);
            $modified_header[] = \Str::slug($header_key, '_');
        }
        return $modified_header;
    }

    private function translate($collection){
        foreach ($this->translatable as $item){
            foreach (config('app.locales') as $locale => $language){
                $collection[$item][$locale] = $collection[$item."_".$locale];
                unset($collection[$item."_".$locale]);
            }
        }
        return $collection;
    }

    private function trim($collection){
        foreach ($collection as $label => $item){
            if (!$label || in_array($label, ['id', 'created_at', 'status', 'updated_at', 'published_at', 'slug']))
                unset($collection[$label]);
        }
        return $collection;
    }
}
