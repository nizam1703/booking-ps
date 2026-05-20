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
    Schema::table('playstations', function (Blueprint $table) {
        $table->string('room_category')->default('PS4');
        $table->string('image')->nullable();
        $table->text('specs')->nullable();
        $table->text('services')->nullable();
    });
}

public function down(): void
{
    Schema::table('playstations', function (Blueprint $table) {
        $table->dropColumn([
            'room_category',
            'image',
            'specs',
            'services'
        ]);
    });
}
};
