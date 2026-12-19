<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('audit_logs', function (Blueprint $table) {
            $table->string('event', 100)->nullable()->index();
            $table->string('severity', 20)->default('info')->index();
            $table->string('request_id', 64)->nullable()->index();
            $table->string('route', 255)->nullable();
            $table->string('method', 10)->nullable();
            $table->unsignedSmallInteger('status_code')->nullable();
            $table->string('previous_hash', 64)->nullable();
            $table->string('hash', 64)->nullable()->index();
        });
    }

    public function down(): void
    {
        Schema::table('audit_logs', function (Blueprint $table) {
            $table->dropColumn([
                'event',
                'severity',
                'request_id',
                'route',
                'method',
                'status_code',
                'previous_hash',
                'hash',
            ]);
        });
    }
};
