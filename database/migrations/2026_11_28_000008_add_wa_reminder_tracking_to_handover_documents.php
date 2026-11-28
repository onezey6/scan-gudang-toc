<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('handover_documents', function (Blueprint $table) {
            $table->timestamp('last_wa_reminder_at')->nullable()->after('status');
            $table->unsignedInteger('wa_reminder_count')->default(0)->after('last_wa_reminder_at');
            $table->string('last_wa_reminder_status', 150)->nullable()->after('wa_reminder_count');
        });
    }

    public function down(): void
    {
        Schema::table('handover_documents', function (Blueprint $table) {
            $table->dropColumn(['last_wa_reminder_at', 'wa_reminder_count', 'last_wa_reminder_status']);
        });
    }
};
