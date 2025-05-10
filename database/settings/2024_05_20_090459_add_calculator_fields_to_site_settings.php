<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('site.errors_in_manual_expense_reports', '19');
        $this->migrator->add('site.manual_report_submission_time', '20');
        $this->migrator->add('site.additional_minutes_to_correct_single_expense_report', '18');
    }
};
