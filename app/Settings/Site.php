<?php

namespace App\Settings;

use App\Helpers\TranslatableSettings;
use Spatie\LaravelSettings\Settings;

class Site extends Settings
{
    use TranslatableSettings;

    private array $translatable = [
        'fav_icon', 'logo', 'footer_logo', 'address', 'privacy_policy_link', 'terms_and_conditions_link'
    ];


    public ?string $fav_icon;

    public ?array $logo;
    public ?array $footer_logo;
    public ?array $address;


    public ?string $email;
    public ?string $support_email;

    public ?string $facebook_link;
    public ?string $twitter_link;
    public ?string $linkedin_link;
    public ?string $app_store_link;
    public ?string $play_store_link;

    public ?string $google_tag_code;
    public ?string $google_analytics_code;
    public ?string $meta_pixel_code;
    public ?string $linked_in_partner_id;


    public ?int $default_page_size;
    public ?int $insights_page_size;
    public ?int $blogs_page_size;
    public ?string $captcha_secret_key;
    public ?string $captcha_site_key;
    public bool $enable_captcha;
    public ?array $footer_about_text;

    public ?array $privacy_policy_link;
    public ?array $terms_and_conditions_link;

    public ?string $headquarter_longitude;
    public ?string $headquarter_latitude;

    public ?int $errors_in_manual_expense_reports;
    public ?int $manual_report_submission_time;
    public ?int $additional_minutes_to_correct_single_expense_report;

    public ?string $contact_us_mailing_list;
    public ?string $book_a_demo_mailing_address;


    public static function group(): string
    {
        return 'site';
    }
}
