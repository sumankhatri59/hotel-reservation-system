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
    Schema::table('customers', function (Blueprint $table) {
        $table->string('id_type')->nullable()->after('address');
        $table->string('license_state')->nullable()->after('id_type');
        $table->string('license_number')->nullable()->after('license_state');
        $table->string('card_number')->nullable()->after('license_number');
        $table->string('passport_number')->nullable()->after('card_number');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    Schema::table('customers', function (Blueprint $table) {
        $table->dropColumn([
            'id_type',
            'license_state',
            'license_number',
            'card_number',
            'passport_number',
        ]);
    });
}
};
