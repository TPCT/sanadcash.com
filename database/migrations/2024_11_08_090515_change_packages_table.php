<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('packages', static function (Blueprint $table) {
            $table->dropColumn('minimum_users');
            $table->dropColumn('maximum_virtual_cards');
            $table->dropColumn('expense_tracking');
            $table->dropColumn('intelligent_scan');
            $table->dropColumn('employee_wallet_support');
            $table->dropColumn('multiple_branches');
            $table->dropColumn('project_based_expense_tracking');
            $table->dropColumn('workflow_approval');
            $table->dropColumn('dedicated_account_manager');
            $table->dropColumn('travel_management');
            $table->dropColumn('bill_payment');
            $table->dropColumn('customized_company_policies');
            $table->longText('features')->after('offer_title');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
