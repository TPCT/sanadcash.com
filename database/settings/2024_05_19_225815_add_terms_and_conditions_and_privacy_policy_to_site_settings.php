<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('site.terms_and_conditions_link');
        $this->migrator->add('site.privacy_policy_link');
    }
};
