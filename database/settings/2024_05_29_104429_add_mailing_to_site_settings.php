<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('site.contact_us_mailing_list', '');
        $this->migrator->add('site.book_a_demo_mailing_address', '');
    }
};
