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
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code_asset')->unique();
            $table->string('brand');
            $table->unsignedBigInteger('type_id');
            $table->unsignedBigInteger('created_by');
            $table->string('image_assets')->nullable();
            $table->text('description');
            $table->boolean('active')->default(true);
            $table->timestamps();

            $table->foreign('type_id')->references('id')->on('asset_types')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
