<?php

namespace App\Helpers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class Utilities
{
    public const PUBLISHED = 1;
    public const PENDING = 0;

    public static function trimParagraph($data): array|string|null
    {
        $re = '/<p.*?>|<pre.*?>|<\/p>|<\/pre>/m';
        return self::trimUnOrderedList(preg_replace($re, '', $data));
    }

    public static function trimUnOrderedList($data, $class='sharing'): array|string|null
    {
        $re = '/<ul.*?>/m';
        return preg_replace($re, "<ul class='{$class}'>", $data);
    }

    public static function trimOrderList($data, $class='number'): array|string|null
    {
        $re = '/<ol.*?>/m';
        return preg_replace($re, "<ol class='{$class}'>", $data);
    }

    public static function getActiveLink($link): string
    {
        $link_url = trim($link['link'][app()->getLocale()], '/');
        $request_url = trim(implode('/', \request()->segments()), '/');

        if ($link_url == $request_url)
            return "active";

        if (request()->route()->isFallback){
            foreach($link['children'] ?? [] as $child){
                if (!isset($child['link']))
                    continue;
                $child_link_url = trim($child['link'][app()->getLocale()], '/');

                if ($child_link_url == $request_url)
                    return "active";
            }
        }

        return "";
    }

    public static function str_replace_limit($search, $replace, $string, $limit = 1) {
        $pos = strpos($string, $search);

        if ($pos === false) {
            return $string;
        }

        $searchLen = strlen($search);

        for ($i = 0; $i < $limit; $i++) {
            $string = substr_replace($string, $replace, $pos, $searchLen);

            $pos = strpos($string, $search);

            if ($pos === false) {
                break;
            }
        }

        return $string;
    }

    static function getMimeType($fileName)
    {
        $mime = null;
        // Try fileinfo first
        if (function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME);
            if ($finfo !== false) {
                $mime = finfo_file($finfo, $fileName);
                finfo_close($finfo);
            }
        }
        // Fallback to mime_content_type() if finfo didn't work
        if (is_null($mime) && function_exists('mime_content_type')) {
            $mime = mime_content_type($fileName);
        }
        // Final fallback, detection based on extension
        if (is_null($mime)) {
            $extension = self::getTypeIcon(getTypeIcon);
            if (array_key_exists($extension, self::$mimeMap)) {
                $mime = self::$mimeMap[$extension];
            } else {
                $mime = "application/octet-stream";
            }
        }
        return $mime;
    }
}
