<?php

namespace App\Helpers;

use Awcodes\Curator\Models\Media;

trait HasMedia
{
    private function getMedia($id){
        return Media::where(
            'id', $id
        )->pluck('path')->first();
    }
    public function getMediaAttribute(){
        if (is_numeric($this->image))
            return $this->getMedia($this->image);
        if (is_array($this->image)){
            $media = [];
            foreach ($this->image as $key => $value)
                $media[$key] = $this->getMedia($value);
            return $media;
        }
        return $this->image;
    }

    public function getMobileMediaAttribute(){
        if (is_numeric($this->mobile_image))
            return $this->getMedia($this->mobile_image);
        if (is_array($this->mobile_image)){
            $media = [];
            foreach ($this->mobile_image as $key => $value)
                $media[$key] = $this->getMedia($value);
            return $media;
        }
        return $this->mobile_image;
    }

    public function getHeaderImageMediaAttribute(){
        if (is_numeric($this->header_image))
            return $this->getMedia($this->header_image);
        return $this->header_image;
    }
}