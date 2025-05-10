<?php

namespace App\Helpers;


use Carbon\Carbon;

trait HasTimestamps
{
    const Months = array(
        "Jan" => "يناير",
        "Feb" => "فبراير",
        "Mar" => "مارس",
        "Apr" => "أبريل",
        "May" => "مايو",
        "Jun" => "يونيو",
        "Jul" => "يوليو",
        "Aug" => "أغسطس",
        "Sep" => "سبتمبر",
        "Oct" => "أكتوبر",
        "Nov" => "نوفمبر",
        "Dec" => "ديسمبر"
    );

    private static function convertToArabicMonth($date){
        if (app()->getLocale() == "ar"){
            foreach (static::Months as $month => $arabic_month)
                $date = str_replace($month, $arabic_month, $date);
            return $date;
        }
        return $date;
    }
    public function publishedAt(): string
    {
        return static::convertToArabicMonth(Carbon::createFromFormat('Y-m-d H:i:s', $this->published_at)->format('d M Y'));
    }

    public function publishedAtForHumans(): string
    {
        return static::convertToArabicMonth(Carbon::createFromFormat('Y-m-d H:i:s', $this->published_at)->format('M jS Y'));
    }

    public function publishedAtForHumans2(){
        return static::convertToArabicMonth(Carbon::createFromFormat('Y-m-d H:i:s', $this->published_at)->format('M d, Y'));
    }
}
