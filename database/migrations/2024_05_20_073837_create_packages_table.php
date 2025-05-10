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
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(\App\Models\User::class)->index()->constrained()->cascadeOnDelete();
            $table->foreignIdFor(\App\Models\Dropdown::class)->index()->constrained()->cascadeOnDelete();
            $table->text('name');
            $table->float('price')->default(0);
            $table->text('offer_title')->nullable();
            $table->text('minimum_users')->nullable();
            $table->text('maximum_virtual_cards')->nullable();
            $table->text('expense_tracking')->nullable();
            $table->text('intelligent_scan')->nullable();
            $table->text('employee_wallet_support')->nullable();
            $table->text('multiple_branches')->nullable();
            $table->text('project_based_expense_tracking')->nullable();
            $table->text('workflow_approval')->nullable();
            $table->text('customized_company_policies')->nullable();
            $table->text('dedicated_account_manager')->nullable();
            $table->text('travel_management')->nullable();
            $table->text('bill_payment')->nullable();
            $table->boolean('status')->default(1);
            $table->unsignedBigInteger('weight')->default(0);
            $table->timestamp('published_at');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
