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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('journal')->nullable();
            $table->string('email')->unique();
            $table->string('first_name')->nullable();
            $table->string('business')->nullable();
        
            // Address
            $table->string('address_lookup')->nullable();
            $table->string('address_no')->nullable();
            $table->string('address_suburb')->nullable();
            $table->string('address_state')->nullable();
            $table->string('address_postcode')->nullable();
            $table->boolean('address_not_given')->default(false);
        
            // Mailing address
            $table->text('mailing_address')->nullable();
            $table->boolean('mailing_same_as_above')->default(false);
        
            // Support & Pricing
            $table->string('level_of_support')->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->decimal('custom_price', 10, 2)->nullable();
        
            // Notes
            $table->text('personal_note')->nullable();
        
            // Authority
            $table->string('authority_first_name')->nullable();
            $table->string('authority_last_name')->nullable();
        
            // Phones
            $table->string('landline')->nullable();
            $table->boolean('no_landline')->default(false);
        
            // Mobile
            $table->string('mobile')->nullable();
            $table->boolean('no_mobile')->default(false);
        
            $table->string('website')->nullable();
            // Consent fields (for email confirmation flow)
            $table->string('consent_token')->nullable();
            $table->boolean('agreed')->default(false);
        
            $table->timestamps();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
