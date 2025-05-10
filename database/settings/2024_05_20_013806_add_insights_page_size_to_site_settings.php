<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('site.insights_page_size', 10);
        $this->migrator->add('site.blogs_page_size', 10);
    }
};
