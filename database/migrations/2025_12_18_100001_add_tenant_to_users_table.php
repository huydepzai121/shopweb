<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('tenant_id')->nullable()->after('id');
            $table->string('phone', 20)->nullable()->after('email');
            $table->string('address', 255)->nullable()->after('phone');
            $table->string('avatar')->nullable()->after('address');
            $table->enum('role', ['admin', 'manager', 'staff'])->default('staff')->after('avatar');
            $table->boolean('is_active')->default(true)->after('role');
            $table->timestamp('last_login_at')->nullable()->after('is_active');
            $table->string('locale', 5)->default('vi')->after('last_login_at');
            $table->unsignedBigInteger('created_by')->nullable()->after('remember_token');
            $table->unsignedBigInteger('updated_by')->nullable()->after('created_by');
            $table->softDeletes();

            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');

            $table->index('tenant_id');
            $table->index('is_active');
            $table->index(['tenant_id', 'email']);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
            $table->dropForeign(['created_by']);
            $table->dropForeign(['updated_by']);
            $table->dropIndex(['tenant_id']);
            $table->dropIndex(['is_active']);
            $table->dropIndex(['tenant_id', 'email']);
            $table->dropColumn([
                'tenant_id',
                'phone',
                'address',
                'avatar',
                'role',
                'is_active',
                'last_login_at',
                'locale',
                'created_by',
                'updated_by',
                'deleted_at',
            ]);
        });
    }
};

