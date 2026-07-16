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
        Schema::table('payments', function (Blueprint $table) {
            $table->boolean('is_cod')->default(false);
            $table->foreignId('cod_collected_by')->nullable()->constrained('users')->onDelete('set null');
            $table->boolean('is_reconciled')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['cod_collected_by']);
            $table->dropColumn(['is_cod', 'cod_collected_by', 'is_reconciled']);
        });
    }
};
