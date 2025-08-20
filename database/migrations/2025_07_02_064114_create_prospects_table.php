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
        Schema::create('prospects', function (Blueprint $table) {
            $table->id();
            
            // Basic contact information
            $table->string('name');
            $table->string('phone', 20);
            $table->string('email')->nullable();
            $table->string('company')->nullable();
            
            // Enquiry details
            $table->string('subject')->nullable();
            $table->text('message')->nullable();
            
            // Product-related fields
            $table->unsignedBigInteger('product_id')->nullable();
            $table->string('product_name')->nullable();
            $table->integer('quantity')->nullable();
            $table->string('unit', 50)->nullable();
            
            // Lead management fields
            $table->enum('source', [
                'website_contact', 'product_enquiry', 'quick_enquiry', 
                'phone_call', 'whatsapp', 'email', 'social_media', 
                'referral', 'trade_show', 'other'
            ])->default('website_contact');
            
            $table->enum('priority', ['low', 'medium', 'high'])->default('medium');
            $table->enum('status', ['new', 'contacted', 'qualified', 'converted', 'closed'])->default('new');
            
            // Follow-up and assignment
            $table->timestamp('follow_up_date')->nullable();
            $table->unsignedBigInteger('assigned_to')->nullable();
            $table->text('notes')->nullable();
            
            // Tracking fields
            $table->ipAddress('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->boolean('newsletter_subscription')->default(false);
            
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index(['status', 'priority']);
            $table->index(['source', 'created_at']);
            $table->index('follow_up_date');
            $table->index('phone');
            $table->index('email');
            
            // Foreign key constraints
            $table->foreign('product_id')->references('id')->on('products')->onDelete('set null');
            $table->foreign('assigned_to')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prospects');
    }
};