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
        Schema::table('complaints', function (Blueprint $table) {
            $table->boolean('is_claim')->default(false);
            $table->string('evidence_path')->nullable();
            $table->decimal('claim_amount', 15, 2)->nullable();
            $table->string('claim_status')->nullable(); // Pending, Approved, Rejected, Paid
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            $table->dropColumn(['is_claim', 'evidence_path', 'claim_amount', 'claim_status']);
        });
    }
};
