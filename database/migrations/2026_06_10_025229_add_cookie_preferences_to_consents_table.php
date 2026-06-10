<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('consents', function (Blueprint $table) {
            $table->boolean('performance_cookies')->default(false)->after('status');
            $table->boolean('marketing_cookies')->default(false)->after('performance_cookies');
        });
    }

    public function down(): void
    {
        Schema::table('consents', function (Blueprint $table) {
            $table->dropColumn([
                'performance_cookies',
                'marketing_cookies',
            ]);
        });
    }
};