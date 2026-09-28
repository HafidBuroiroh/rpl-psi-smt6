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
        
        Schema::create('asset_incomings', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('vendor');
            $table->text('note');
            $table->unsignedBigInteger('asset_id');
            $table->integer('qty');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('confirm_by')->nullable();
            $table->dateTime('confirmed_at')->nullable();
            $table->decimal('cost', 18, 2)->default(0);
            $table->enum('status', ['draft', 'confirmed', 'partial', 'done', 'cancel']);
            $table->boolean('active')->default(true);
            $table->timestamps();

            $table->foreign('asset_id')->references('id')->on('assets')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('confirm_by')->references('id')->on('users')->onDelete('cascade');
        });
        
        Schema::create('receipt_assets', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedBigInteger('incoming_id');
            $table->unsignedBigInteger('asset_id');
            $table->integer('qty')->nullable();
            $table->unsignedBigInteger('receive_by')->nullable();
            $table->dateTime('receive_date')->nullable();
            $table->string('receive_doc')->nullable();
            $table->enum('status', ['waiting', 'done', 'cancel']);
            $table->timestamps();

            $table->foreign('incoming_id')->references('id')->on('asset_incomings')->onDelete('cascade');
            $table->foreign('asset_id')->references('id')->on('assets')->onDelete('cascade');
            $table->foreign('receive_by')->references('id')->on('users')->onDelete('cascade');
        });

        Schema::create('adjustments', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('type', ['in', 'out']);
            $table->enum('status', ['draft', 'done', 'cancel']);
            $table->text('reason');
            $table->text('reason_cancel')->nullable();
            $table->unsignedBigInteger('asset_id');
            $table->integer('qty');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('confirm_by')->nullable();
            $table->dateTime('confirmed_at')->nullable();
            $table->decimal('cost', 18, 2)->default(0);
            $table->boolean('active')->default(true);
            $table->timestamps();

            $table->foreign('asset_id')->references('id')->on('assets')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('confirm_by')->references('id')->on('users')->onDelete('cascade');
        });
        
        Schema::create('asset_tags', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->unsignedBigInteger('asset_id');
            $table->unsignedBigInteger('adjustment_source_id')->nullable();
            $table->enum('status', ['available', 'assign', 'in_service', 'dispose']);
            $table->unsignedBigInteger('incoming_source')->nullable();
            $table->date('purchase_date')->nullable();
            $table->dateTime('last_assigned_date')->nullable();
            $table->dateTime('last_return_date')->nullable();
            $table->dateTime('last_service_date')->nullable();
            $table->integer('service_count')->default(0);
            $table->integer('assign_count')->default(0);
            $table->dateTime('disposed_at')->nullable();
            $table->decimal('decision_score', 5, 2)->default(0);
            $table->enum('recommendation', ['sangat_layak', 'layak', 'butuh_penggantian', 'dispose'])->default('layak');
            $table->dateTime('evaluation_date')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();

            $table->foreign('asset_id')->references('id')->on('assets')->onDelete('cascade');
            $table->foreign('incoming_source')->references('id')->on('asset_incomings')->onDelete('cascade');
            $table->foreign('adjustment_source_id')->references('id')->on('adjustments')->onDelete('cascade');
        });

        Schema::create('workplaces', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description');
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('workplace_user', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('workplace_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();

            $table->foreign('workplace_id')->references('id')->on('workplaces')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->timestamps();
        });

        Schema::create('asset_assignments', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedBigInteger('workplace_id');
            $table->dateTime('assigned_date');
            $table->dateTime('returned_date')->nullable();
            $table->enum('status', ['assign', 'return']);
            $table->boolean('active')->default(true);
            $table->timestamps();

            $table->foreign('workplace_id')->references('id')->on('workplaces')->onDelete('cascade');
        });

        Schema::create('asset_assignment_tag', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('asset_tag_id')->nullable();
            $table->unsignedBigInteger('assignment_id')->nullable();

            $table->foreign('asset_tag_id')->references('id')->on('asset_tags')->onDelete('cascade');
            $table->foreign('assignment_id')->references('id')->on('asset_assignments')->onDelete('cascade');
            $table->timestamps();
        });

        Schema::create('asset_services', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedBigInteger('asset_tag_id');
            $table->text('reason');
            $table->string('condition_asset');
            $table->enum('status', ['draft', 'in_service', 'done_service', 'cancel']);
            $table->dateTime('service_date')->nullable();
            $table->dateTime('end_service_date')->nullable();
            $table->unsignedBigInteger('request_by');
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->text('reason_cancel')->nullable();
            $table->decimal('cost_service', 18, 2)->default(0);
            $table->boolean('active')->default(true);
            $table->timestamps();
            
            $table->foreign('asset_tag_id')->references('id')->on('asset_tags')->onDelete('cascade');
            $table->foreign('request_by')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('approved_by')->references('id')->on('users')->onDelete('cascade');
        });
        
        Schema::create('asset_disposes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedBigInteger('asset_tag_id');
            $table->text('reason');
            $table->string('condition_asset');
            $table->enum('status', ['draft', 'done', 'cancel']);
            $table->dateTime('dispose_date')->nullable();
            $table->text('reason_cancel')->nullable();
            $table->unsignedBigInteger('dispose_by')->nullable();
            $table->unsignedBigInteger('request_by');
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
            
            $table->foreign('asset_tag_id')->references('id')->on('asset_tags')->onDelete('cascade');
            $table->foreign('request_by')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('dispose_by')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('approved_by')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_assignment_tag');
        Schema::dropIfExists('asset_disposes');
        Schema::dropIfExists('asset_services');
        Schema::dropIfExists('asset_assignments');
        Schema::dropIfExists('workplace_user');
        Schema::dropIfExists('workplaces');
        Schema::dropIfExists('asset_tags');
        Schema::dropIfExists('receipt_assets');
        Schema::dropIfExists('asset_incomings');
        Schema::dropIfExists('adjustments');
    }
};
