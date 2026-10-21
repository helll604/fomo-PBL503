<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('organizer_profiles', function (Blueprint $table) {
            $table->string('pic_name')->after('organization_name');
            $table->string('whatsapp', 20)->after('pic_name');
            $table->text('address')->after('whatsapp');
            $table->string('bank_type', 50)->after('address');
            $table->string('bank_account')->after('bank_type');
            $table->string('account_name')->after('bank_account');
        });
    }

    public function down(): void
    {
        Schema::table('organizer_profiles', function (Blueprint $table) {
            $table->dropColumn(['pic_name', 'whatsapp', 'address', 'bank_type', 'bank_account', 'account_name']);
        });
    }
};