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
        Schema::table('form_submissions', function (Blueprint $table) {
            // Make message nullable as per requirements
            $table->text('message')->nullable()->change();

            // Add source column
            $table->string('source')->nullable()->after('message');

            // Remove the status column as it's not in requirements
            $table->dropColumn('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('form_submissions', function (Blueprint $table) {
            // Revert message to not nullable
            $table->text('message')->nullable(false)->change();

            // Remove the source column
            $table->dropColumn('source');

            // Add back the status column
            $table->enum('status', ['new', 'in_progress', 'resolved'])->default('new');
        });
    }
};
