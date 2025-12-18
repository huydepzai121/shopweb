<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('files', function (Blueprint $table) {
            $table->id();
            $table->string('tenant_id')->nullable();
            $table->string('name');
            $table->string('original_name');
            $table->string('path');
            $table->string('disk')->default('public');
            $table->unsignedBigInteger('size'); // in bytes
            $table->string('mime_type');
            $table->string('collection')->default('default'); // avatar, product_image, etc.
            $table->nullableMorphs('fileable'); // polymorphic relation
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('tenant_id')->references('id')->on('tenants')->nullOnDelete();
            $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
            $table->foreign('deleted_by')->references('id')->on('users')->nullOnDelete();
            $table->index('tenant_id');
            $table->index('collection');
        });

        // Add avatar_id to users table
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('avatar_id')->nullable()->after('locale');
            $table->foreign('avatar_id')->references('id')->on('files')->nullOnDelete();
        });

        // Add avatar_id to shippers table
        Schema::table('shippers', function (Blueprint $table) {
            $table->unsignedBigInteger('avatar_id')->nullable()->after('phone');
            $table->foreign('avatar_id')->references('id')->on('files')->nullOnDelete();
        });

        // Add image_id to products table
        Schema::table('products', function (Blueprint $table) {
            $table->unsignedBigInteger('image_id')->nullable()->after('description');
            $table->foreign('image_id')->references('id')->on('files')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['image_id']);
            $table->dropColumn('image_id');
        });

        Schema::table('shippers', function (Blueprint $table) {
            $table->dropForeign(['avatar_id']);
            $table->dropColumn('avatar_id');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['avatar_id']);
            $table->dropColumn('avatar_id');
        });

        Schema::dropIfExists('files');
    }
};
