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
        Schema::dropIfExists('contact_us_forms');
        Schema::create('contact_us_forms', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(\App\Models\Dropdown::class, 'where_did_you_heard_about_us')
                ->index()->references('id')->on('dropdowns')->cascadeOnDelete();
            $table->string('company_name')->nullable(false);
            $table->string('first_name')->nullable(false);
            $table->string('last_name')->nullable(false);
            $table->string('email')->nullable(false);
            $table->string('mobile')->nullable(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contact_us_forms', function (Blueprint $table) {
            //
        });
    }
};
