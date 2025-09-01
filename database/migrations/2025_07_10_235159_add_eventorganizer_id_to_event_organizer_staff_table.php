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
        Schema::table('event_organizer_staff', function (Blueprint $table) {
            $table->foreignId('event_organizer_id')->constrained()->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('event_organizer_staff', function (Blueprint $table) {
            $table->dropForeign(['event_organizer_id']); // or ['eventorganizer_id']
            $table->dropColumn('event_organizer_id');
        });
    }
};
