<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('customers')) {
            Schema::create('customers', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email')->nullable()->unique();
                $table->string('phone', 15)->nullable()->unique();
                $table->string('password')->nullable();
                $table->string('otp', 10)->nullable();
                $table->timestamp('otp_expires_at')->nullable();
                $table->boolean('is_verified')->default(false);
                $table->boolean('is_active')->default(true);
                $table->rememberToken();
                $table->timestamps();
            });

            return;
        }

        Schema::table('customers', function (Blueprint $table) {
            if (!Schema::hasColumn('customers', 'password')) {
                $table->string('password')->nullable()->after('phone');
            }

            if (!Schema::hasColumn('customers', 'otp')) {
                $table->string('otp', 10)->nullable()->after('password');
            }

            if (!Schema::hasColumn('customers', 'otp_expires_at')) {
                $table->timestamp('otp_expires_at')->nullable()->after('otp');
            }

            if (!Schema::hasColumn('customers', 'is_verified')) {
                $table->boolean('is_verified')->default(false)->after('otp_expires_at');
            }

            if (!Schema::hasColumn('customers', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('is_verified');
            }

            if (!Schema::hasColumn('customers', 'remember_token')) {
                $table->rememberToken();
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
